<?php
require_once __DIR__ . '/admin/config/db.php';
require_once __DIR__ . '/inc/i18n.php';

// Slug is optional: no slug -> "Browse by Region" index; slug -> province news
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$is_index = ($slug === '');

$province = null;
$page_not_found = false;

if (!$is_index) {
    $stmt = $pdo->prepare("SELECT * FROM provinces WHERE slug = ?");
    $stmt->execute([$slug]);
    $province = $stmt->fetch();
    if (!$province) {
        http_response_code(404);
        $page_not_found = true;
    }
}

// Categories for nav
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

// All provinces (also available as $pm_provinces_nav from i18n include)
$all_provinces = $pdo->query("SELECT id, name, name_id, slug FROM provinces ORDER BY name ASC")->fetchAll();

// Articles for this province (paginated)
$articles = [];
$total_articles = 0;
$total_pages = 0;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
if (!$is_index && !$page_not_found) {
    $per_page = 9;
    $offset = ($page - 1) * $per_page;

    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE province_id = ?");
    $count_stmt->execute([$province['id']]);
    $total_articles = $count_stmt->fetchColumn();
    $total_pages = ceil($total_articles / $per_page);

    $stmt = $pdo->prepare("SELECT a.id, a.title, a.slug, a.image_path, a.views, a.published_at,
                                  SUBSTRING(a.content, 1, 500) as content,
                                  c.name as category_name, c.name_id as category_name_id, c.slug as category_slug
                           FROM articles a
                           LEFT JOIN categories c ON a.category_id = c.id
                           WHERE a.province_id = ?
                           ORDER BY a.published_at DESC
                           LIMIT ? OFFSET ?");
    $stmt->execute([$province['id'], $per_page, $offset]);
    $articles = $stmt->fetchAll();
}

// Breaking news for ticker
$breaking_news = $pdo->query("SELECT title, slug FROM articles WHERE is_breaking = 1 ORDER BY published_at DESC LIMIT 5")->fetchAll();

// Trending for sidebar
$trending_news = $pdo->query("SELECT a.id, a.title, a.slug, a.views, c.name as category_name, c.name_id as category_name_id
                              FROM articles a
                              LEFT JOIN categories c ON a.category_id = c.id
                              WHERE is_trending = 1 ORDER BY views DESC LIMIT 5")->fetchAll();

$page_title = $is_index
    ? t('browse_by_region') . ' — Perdana Mentri'
    : ($page_not_found ? t('province_not_found') . ' — Perdana Mentri'
                       : pm_name($province) . ' ' . t('news_word') . ' — Perdana Mentri');
?>
<!DOCTYPE html>
<html lang="<?php echo pm_lang(); ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <?php if (!$is_index && !$page_not_found): ?>
  <meta name="description" content="<?php echo htmlspecialchars(sprintf(pm_lang() === 'id' ? 'Berita terkini dari %s di Perdana Mentri.' : 'The latest news from %s on Perdana Mentri.', pm_name($province))); ?>">
  <?php endif; ?>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='12' fill='%2316A34A'/><text x='50' y='68' font-family='Arial' font-weight='900' font-size='55' fill='white' text-anchor='middle'>PM</text></svg>">
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
  <style>
    /* ===== PROVINCE / REGION PAGE ===== */
    .cat-header { background: var(--bg-secondary); border-bottom: 1px solid var(--border-color); padding: var(--space-lg) 0; margin-bottom: var(--space-2xl); }
    .cat-header__inner { display: flex; align-items: center; gap: var(--space-lg); }
    .cat-header__icon { width: 58px; height: 58px; background: var(--color-accent-light); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; font-size: 1.65rem; flex-shrink: 0; border: 1px solid rgba(22,163,74,0.15); }
    .cat-header__info { flex: 1; min-width: 0; }
    .cat-header__breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: var(--text-tertiary); margin-bottom: 5px; }
    .cat-header__breadcrumb a { color: var(--text-secondary); text-decoration: none; }
    .cat-header__breadcrumb a:hover { color: var(--color-accent); }
    .cat-header__title { font-family: var(--font-heading); font-size: 1.45rem; font-weight: 800; color: var(--text-primary); letter-spacing: -0.02em; line-height: 1.2; }
    .cat-header__desc { font-size: 0.82rem; color: var(--text-tertiary); margin-top: 3px; }
    .cat-header__badge { background: var(--color-accent); color: #fff; font-size: 0.78rem; font-weight: 700; padding: 6px 14px; border-radius: var(--radius-full); white-space: nowrap; flex-shrink: 0; }
    @media (max-width: 480px) { .cat-header__badge { display: none; } .cat-header__icon { width: 44px; height: 44px; font-size: 1.3rem; } }

    .category-articles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: var(--space-lg); }

    /* Regions index grid */
    .regions-index { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: var(--space-md); }
    .region-tile { display: flex; align-items: center; gap: 12px; padding: 16px 18px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); text-decoration: none; color: var(--text-primary); font-weight: 600; transition: all var(--transition-fast); }
    .region-tile:hover { border-color: var(--color-accent); color: var(--color-accent); transform: translateY(-2px); box-shadow: var(--shadow-md); }
    .region-tile__pin { font-size: 1.25rem; }
    .region-tile__sub { display: block; font-size: 0.72rem; font-weight: 500; color: var(--text-tertiary); margin-top: 2px; }

    .pagination-wrapper { display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: var(--space-2xl); padding-top: var(--space-xl); border-top: 1px solid var(--border-color); }
    .page-link { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px; padding: 0 12px; border-radius: var(--radius-md); font-size: 0.88rem; font-weight: 600; text-decoration: none; color: var(--text-secondary); background: var(--bg-card); border: 1px solid var(--border-color); transition: all var(--transition-fast); }
    .page-link:hover { background: var(--bg-secondary); border-color: var(--color-accent); color: var(--color-accent); }
    .page-link.active { background: var(--color-accent); border-color: var(--color-accent); color: #fff; }
    .page-link.disabled { opacity: 0.4; pointer-events: none; }

    .cat-not-found { text-align: center; padding: var(--space-3xl) var(--space-xl); }
    .cat-not-found-icon { font-size: 5rem; margin-bottom: var(--space-lg); }
    .cat-not-found h1 { font-family: var(--font-heading); font-size: 2rem; font-weight: 800; margin-bottom: var(--space-md); color: var(--text-primary); }
    .cat-not-found p { color: var(--text-secondary); font-size: 1.05rem; margin-bottom: var(--space-xl); }
    .cat-not-found-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: var(--color-accent); color: #fff; font-weight: 600; font-size: 0.95rem; border-radius: var(--radius-md); text-decoration: none; }
    .empty-category { text-align: center; padding: var(--space-3xl) var(--space-xl); color: var(--text-tertiary); }
    .empty-category-icon { font-size: 4rem; margin-bottom: var(--space-md); }
    @media (max-width: 768px) { .category-articles-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>

  <!-- ========== BREAKING NEWS TICKER ========== -->
  <div class="ticker" id="ticker">
    <div class="ticker__label">
      <span class="ticker__dot"></span>
      <?php echo t('breaking_news'); ?>
    </div>
    <div class="ticker__track">
      <div class="ticker__content" id="tickerContent">
        <?php foreach($breaking_news as $bn): ?>
        <a href="article.php?slug=<?php echo urlencode($bn['slug']); ?>" class="ticker__item" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($bn['title']); ?></a>
        <?php endforeach; ?>
        <?php foreach($breaking_news as $bn): ?>
        <a href="article.php?slug=<?php echo urlencode($bn['slug']); ?>" class="ticker__item" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($bn['title']); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- ========== NAVIGATION ========== -->
  <nav class="nav" id="navbar">
    <div class="container">
      <div class="nav__top">
        <a href="index.php" class="nav__brand">
          <div class="nav__logo">
            <div class="nav__logo-icon">PM</div>
            <div class="nav__logo-text">
              <span class="name">PERDANA MENTRI</span>
              <span class="tagline"><?php echo t('tagline'); ?></span>
            </div>
          </div>
        </a>
        <div class="nav__actions">
          <div class="nav__datetime" id="navDatetime">
            <span class="nav__date" id="navDate"></span>
            <span class="nav__time" id="navTime"></span>
          </div>

          <!-- Language switcher -->
          <div class="lang-switch" role="group" aria-label="<?php echo t('aria_lang'); ?>">
            <a href="<?php echo pm_lang_url('id'); ?>" class="lang-switch__btn <?php echo pm_lang() === 'id' ? 'active' : ''; ?>">ID</a>
            <a href="<?php echo pm_lang_url('en'); ?>" class="lang-switch__btn <?php echo pm_lang() === 'en' ? 'active' : ''; ?>">EN</a>
          </div>

          <button class="nav__btn" id="searchToggle" aria-label="<?php echo t('aria_search'); ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </button>
          <button class="nav__btn" id="themeToggle" aria-label="<?php echo t('aria_theme'); ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="themeIcon">
              <circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
            </svg>
          </button>
          <button class="nav__btn" id="menuToggle" aria-label="<?php echo t('aria_menu'); ?>" style="display:none;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
        </div>
      </div>
    </div>

    <div class="nav__categories">
      <div class="container">
        <ul class="nav__cat-list" id="categoryNav">
          <li class="nav__cat-item" data-category="latest"><a href="index.php" style="color:inherit;text-decoration:none;">🏠 <?php echo t('latest'); ?></a></li>
          <!-- Regions dropdown -->
          <li class="nav__cat-item nav__regions">
            <a href="province.php" style="color:inherit;text-decoration:none;">📍 <?php echo t('regions'); ?> ▾</a>
            <div class="regions-menu">
              <a class="regions-menu__all" href="province.php"><?php echo t('all_regions'); ?></a>
              <div class="regions-menu__grid">
                <?php foreach ($all_provinces as $prov): ?>
                <a href="province.php?slug=<?php echo urlencode($prov['slug']); ?>"><?php echo htmlspecialchars(pm_name($prov)); ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          </li>
          <?php foreach ($categories as $cat): ?>
          <li class="nav__cat-item" data-category="<?php echo $cat['slug']; ?>">
            <a href="category.php?slug=<?php echo urlencode($cat['slug']); ?>" style="color:inherit;text-decoration:none;"><?php echo htmlspecialchars(pm_name($cat)); ?></a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ========== SEARCH OVERLAY ========== -->
  <div class="search-overlay" id="searchOverlay">
    <div class="search-box">
      <input type="text" class="search-box__input" placeholder="<?php echo t('search_placeholder'); ?>" id="searchInput" autocomplete="off">
      <p style="font-size:0.78rem; color:var(--text-tertiary); margin-top:var(--space-sm); padding:0 var(--space-sm);"><?php echo t('press'); ?> <kbd style="background:var(--bg-tertiary); padding:2px 6px; border-radius:4px; font-family:var(--font-mono); font-size:0.72rem;">ESC</kbd> <?php echo t('to_close'); ?></p>
    </div>
  </div>

  <!-- ========== MOBILE MENU ========== -->
  <div class="mobile-menu__overlay" id="mobileOverlay"></div>
  <div class="mobile-menu" id="mobileMenu">
    <button class="mobile-menu__close" id="mobileClose" aria-label="<?php echo t('aria_close_menu'); ?>">✕</button>
    <div class="nav__logo" style="margin-bottom:var(--space-lg);">
      <div class="nav__logo-icon">PM</div>
      <div class="nav__logo-text">
        <span class="name">PERDANA MENTRI</span>
        <span class="tagline"><?php echo t('tagline'); ?></span>
      </div>
    </div>
    <ul class="mobile-menu__list">
      <li><a class="mobile-menu__item" href="index.php">🏠 <?php echo t('home'); ?></a></li>
      <li><a class="mobile-menu__item" href="province.php">📍 <?php echo t('regions'); ?></a></li>
      <?php foreach ($categories as $cat): ?>
      <li><a class="mobile-menu__item" href="category.php?slug=<?php echo urlencode($cat['slug']); ?>"><?php echo htmlspecialchars(pm_name($cat)); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <?php if ($page_not_found): ?>
  <!-- ========== 404 ========== -->
  <section class="content">
    <div class="container">
      <div class="cat-not-found">
        <div class="cat-not-found-icon">🗺️</div>
        <h1><?php echo t('province_not_found'); ?></h1>
        <p><?php echo t('province_not_found_msg'); ?></p>
        <a href="province.php" class="cat-not-found-btn">← <?php echo t('all_regions'); ?></a>
      </div>
    </div>
  </section>

  <?php elseif ($is_index): ?>
  <!-- ========== REGIONS INDEX ========== -->
  <div class="cat-header">
    <div class="container">
      <div class="cat-header__inner">
        <div class="cat-header__icon">📍</div>
        <div class="cat-header__info">
          <nav class="cat-header__breadcrumb">
            <a href="index.php"><?php echo t('home'); ?></a>
            <span>›</span>
            <span><?php echo t('regions'); ?></span>
          </nav>
          <h1 class="cat-header__title"><?php echo t('browse_by_region'); ?></h1>
          <p class="cat-header__desc"><?php echo pm_lang() === 'id' ? 'Pilih provinsi untuk melihat berita dari wilayah tersebut' : 'Choose a province to see news from that region'; ?></p>
        </div>
        <span class="cat-header__badge">38 <?php echo t('province_label'); ?></span>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container">
      <div class="regions-index">
        <?php foreach ($all_provinces as $prov): ?>
        <a class="region-tile" href="province.php?slug=<?php echo urlencode($prov['slug']); ?>">
          <span class="region-tile__pin">📍</span>
          <span>
            <?php echo htmlspecialchars(pm_name($prov)); ?>
            <span class="region-tile__sub"><?php echo htmlspecialchars(pm_lang() === 'id' ? ($prov['name'] ?? '') : ($prov['name_id'] ?? '')); ?></span>
          </span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php else: ?>
  <!-- ========== PROVINCE HEADER ========== -->
  <div class="cat-header">
    <div class="container">
      <div class="cat-header__inner">
        <div class="cat-header__icon">📍</div>
        <div class="cat-header__info">
          <nav class="cat-header__breadcrumb">
            <a href="index.php"><?php echo t('home'); ?></a>
            <span>›</span>
            <a href="province.php"><?php echo t('regions'); ?></a>
            <span>›</span>
            <span><?php echo htmlspecialchars(pm_name($province)); ?></span>
          </nav>
          <h1 class="cat-header__title"><?php echo htmlspecialchars(pm_name($province)); ?></h1>
          <p class="cat-header__desc"><?php echo htmlspecialchars(t('prov_desc', pm_name($province))); ?></p>
        </div>
        <span class="cat-header__badge"><?php echo number_format($total_articles); ?> <?php echo t('articles_word'); ?></span>
      </div>
    </div>
  </div>

  <!-- ========== ARTICLES GRID ========== -->
  <section class="content">
    <div class="container">
      <div class="content__grid">
        <main>
          <?php if (empty($articles)): ?>
            <div class="empty-category">
              <div class="empty-category-icon">📭</div>
              <p><?php echo t('no_news_in_province'); ?></p>
            </div>
          <?php else: ?>
            <div class="category-articles-grid">
              <?php foreach ($articles as $idx => $art): ?>
              <article class="news-card animate-fade-in-up <?php echo $idx > 0 ? 'delay-'.min($idx, 5) : ''; ?>">
                <div class="news-card__img-wrapper">
                  <a href="article.php?slug=<?php echo urlencode($art['slug']); ?>">
                    <img src="<?php echo htmlspecialchars($art['image_path'] ?: 'assets/hero-teknologi.png'); ?>" alt="<?php echo htmlspecialchars($art['title']); ?>" class="news-card__img" loading="lazy">
                  </a>
                  <span class="news-card__badge badge badge--info"><?php echo htmlspecialchars(pm_pick($art['category_name'], $art['category_name_id'])); ?></span>
                </div>
                <div class="news-card__body">
                  <h3 class="headline headline--card">
                    <a href="article.php?slug=<?php echo urlencode($art['slug']); ?>" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($art['title']); ?></a>
                  </h3>
                  <p class="news-card__excerpt"><?php echo htmlspecialchars(mb_substr(strip_tags($art['content']), 0, 100)) . '...'; ?></p>
                  <div class="meta">
                    <span><?php echo number_format($art['views']); ?> <?php echo t('views'); ?></span>
                    <span class="meta__dot"></span>
                    <span><?php echo pm_time_ago($art['published_at']); ?></span>
                  </div>
                </div>
              </article>
              <?php endforeach; ?>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pagination-wrapper">
              <a href="province.php?slug=<?php echo urlencode($slug); ?>&page=<?php echo $page - 1; ?>" class="page-link <?php echo $page <= 1 ? 'disabled' : ''; ?>">← <?php echo t('prev'); ?></a>
              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == 1 || $i == $total_pages || abs($i - $page) <= 2): ?>
                  <a href="province.php?slug=<?php echo urlencode($slug); ?>&page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php elseif (abs($i - $page) == 3): ?>
                  <span class="page-link" style="border:none;background:none;">...</span>
                <?php endif; ?>
              <?php endfor; ?>
              <a href="province.php?slug=<?php echo urlencode($slug); ?>&page=<?php echo $page + 1; ?>" class="page-link <?php echo $page >= $total_pages ? 'disabled' : ''; ?>"><?php echo t('next'); ?> →</a>
            </div>
            <?php endif; ?>
          <?php endif; ?>
        </main>

        <!-- Sidebar -->
        <aside class="sidebar">
          <!-- Other Regions -->
          <div class="sidebar__widget">
            <h3 class="sidebar__title"><span class="icon">🗺️</span> <?php echo t('regions'); ?></h3>
            <div style="display:flex; flex-wrap:wrap; gap:6px;">
              <?php foreach ($all_provinces as $prov): ?>
              <a href="province.php?slug=<?php echo urlencode($prov['slug']); ?>" style="font-size:0.78rem; padding:5px 10px; border-radius:var(--radius-full); text-decoration:none; border:1px solid var(--border-color); color:var(--text-secondary); <?php echo ($prov['slug'] === $slug) ? 'background:var(--color-accent-light); color:var(--color-accent); border-color:var(--color-accent);' : ''; ?>"><?php echo htmlspecialchars(pm_name($prov)); ?></a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Trending -->
          <div class="sidebar__widget">
            <h3 class="sidebar__title"><span class="icon">🔥</span> <?php echo t('trending_now'); ?></h3>
            <?php foreach ($trending_news as $idx => $trend): ?>
            <a href="article.php?slug=<?php echo urlencode($trend['slug']); ?>" style="text-decoration: none; color: inherit;">
              <div class="trending-item">
                <span class="trending-item__rank"><?php echo str_pad($idx + 1, 2, '0', STR_PAD_LEFT); ?></span>
                <div class="trending-item__content">
                  <div class="trending-item__title"><?php echo htmlspecialchars($trend['title']); ?></div>
                  <div class="trending-item__meta"><?php echo htmlspecialchars(pm_pick($trend['category_name'], $trend['category_name_id'])); ?> • <?php echo number_format($trend['views']); ?> <?php echo t('views'); ?></div>
                </div>
              </div>
            </a>
            <?php endforeach; ?>
            <?php if(empty($trending_news)): ?>
            <p style="font-size: 0.9rem; color: var(--text-tertiary);"><?php echo t('no_trending'); ?></p>
            <?php endif; ?>
          </div>
        </aside>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ========== FOOTER ========== -->
  <footer class="footer">
    <div class="container">
      <div class="footer__grid">
        <div class="footer__brand">
          <div class="footer__logo">
            <div class="footer__logo-icon">PM</div>
            <span class="footer__logo-name">PERDANA MENTRI</span>
          </div>
          <p class="footer__desc"><?php echo t('footer_desc_short'); ?></p>
          <div class="footer__social">
            <?php foreach (pm_social_links() as $s): ?>
            <a href="<?php echo htmlspecialchars($s['url']); ?>" class="footer__social-link" aria-label="<?php echo htmlspecialchars($s['platform']); ?>"<?php echo ($s['url'] !== '' && $s['url'] !== '#') ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo pm_social_icon($s['icon']); ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div>
          <h4 class="footer__col-title"><?php echo t('footer_categories'); ?></h4>
          <ul class="footer__links">
            <?php foreach ($categories as $cat): ?>
            <li><a href="category.php?slug=<?php echo urlencode($cat['slug']); ?>" class="footer__link"><?php echo htmlspecialchars(pm_name($cat)); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h4 class="footer__col-title"><?php echo t('regions'); ?></h4>
          <ul class="footer__links">
            <?php foreach (array_slice($all_provinces, 0, 8) as $prov): ?>
            <li><a href="province.php?slug=<?php echo urlencode($prov['slug']); ?>" class="footer__link"><?php echo htmlspecialchars(pm_name($prov)); ?></a></li>
            <?php endforeach; ?>
            <li><a href="province.php" class="footer__link"><?php echo t('all_regions'); ?> →</a></li>
          </ul>
        </div>
        <div>
          <h4 class="footer__col-title"><?php echo t('footer_about'); ?></h4>
          <ul class="footer__links">
            <li><a href="#" class="footer__link"><?php echo t('about_us'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('contact'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('privacy_policy'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('terms_conditions'); ?></a></li>
          </ul>
        </div>
      </div>
      <div class="footer__bottom">
        <span>© 2026 Perdana-Mentri.com — <?php echo t('all_rights'); ?></span>
        <div class="footer__bottom-links">
          <a href="#"><?php echo t('privacy_policy'); ?></a>
          <a href="#"><?php echo t('terms_of_service'); ?></a>
        </div>
      </div>
    </div>
  </footer>

  <button class="back-to-top" id="backToTop" aria-label="<?php echo t('aria_back_top'); ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

  <script src="script.js?v=<?php echo filemtime(__DIR__ . '/script.js'); ?>"></script>
</body>
</html>
