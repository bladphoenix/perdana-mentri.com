<?php
require_once __DIR__ . '/admin/config/db.php';
require_once __DIR__ . '/inc/i18n.php';

// Standard columns without content (memory-efficient for listing)
$cols = "a.id, a.title, a.slug, a.image_path, a.is_breaking, a.is_hero, a.is_trending, a.is_editor_pick, a.is_video, a.video_duration, a.views, a.published_at, c.name as category_name, c.name_id as category_name_id";

// Fetch Categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

// Fetch Breaking News
$breaking_news = $pdo->query("SELECT title, slug FROM articles WHERE is_breaking = 1 ORDER BY published_at DESC LIMIT 5")->fetchAll();

// Fetch Hero Article (the only one that needs content for the excerpt)
$hero_main = $pdo->query("SELECT $cols, a.content FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE is_hero = 1 ORDER BY published_at DESC LIMIT 1")->fetch();

// Fetch Side Hero Articles
$hero_sides = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE is_hero = 0 ORDER BY published_at DESC LIMIT 2")->fetchAll();

// Fetch Latest News
$latest_news = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id ORDER BY published_at DESC LIMIT 6")->fetchAll();

// Fetch Trending
$trending_news = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE is_trending = 1 ORDER BY views DESC LIMIT 7")->fetchAll();

// Fetch Editor Picks
$editor_picks = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE is_editor_pick = 1 ORDER BY published_at DESC LIMIT 3")->fetchAll();

// Fetch Videos
$videos = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE is_video = 1 ORDER BY published_at DESC LIMIT 4")->fetchAll();

// Fetch Specific Category Sections
$politik_news = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE c.slug = 'politics' ORDER BY published_at DESC LIMIT 3")->fetchAll();
$ekonomi_news = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE c.slug = 'economy' ORDER BY published_at DESC LIMIT 3")->fetchAll();
$hiburan_news = $pdo->query("SELECT $cols FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE c.slug = 'entertainment' ORDER BY published_at DESC LIMIT 3")->fetchAll();

?>
<!DOCTYPE html>
<html lang="<?php echo pm_lang(); ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perdana Mentri — Latest & Trusted News Portal</title>
  <meta name="description" content="PerdanaMentri.com is the latest, most complete, and most trusted news portal. Get the newest information on politics, economy, technology, sports, entertainment, and world news.">
  <meta name="keywords" content="latest news, today's news, politics, economy, technology, sports, perdana mentri">
  <meta name="author" content="Perdana Mentri">
  <meta property="og:title" content="Perdana Mentri — Latest & Trusted News Portal">
  <meta property="og:description" content="The latest, most complete, and most trusted news portal.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://perdana-mentri.com">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='12' fill='%2316A34A'/><text x='50' y='68' font-family='Arial' font-weight='900' font-size='55' fill='white' text-anchor='middle'>PM</text></svg>">
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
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
        <a href="article.php?slug=<?php echo urlencode($bn['slug']); ?>" class="ticker__item" style="color:inherit;text-decoration:none;"><?php echo htmlspecialchars($bn['title']); ?></a>
        <?php endforeach; ?>
        <!-- Duplicated for seamless scroll -->
        <?php foreach($breaking_news as $bn): ?>
        <a href="article.php?slug=<?php echo urlencode($bn['slug']); ?>" class="ticker__item" style="color:inherit;text-decoration:none;"><?php echo htmlspecialchars($bn['title']); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- ========== NAVIGATION ========== -->
  <nav class="nav" id="navbar">
    <div class="container">
      <div class="nav__top">
        <!-- Logo -->
        <a href="/" class="nav__brand">
          <div class="nav__logo">
            <div class="nav__logo-icon">PM</div>
            <div class="nav__logo-text">
              <span class="name">PERDANA MENTRI</span>
              <span class="tagline"><?php echo t('tagline'); ?></span>
            </div>
          </div>
        </a>

        <!-- DateTime & Actions -->
        <div class="nav__actions">
          <div class="nav__datetime" id="navDatetime">
            <span class="nav__date" id="navDate">Monday, June 30, 2026</span>
            <span class="nav__time" id="navTime">08:00 AM</span>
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

    <!-- Category Navigation -->
    <div class="nav__categories">
      <div class="container">
        <ul class="nav__cat-list" id="categoryNav">
          <li class="nav__cat-item active" data-category="latest"><a href="index.php" style="color:inherit;text-decoration:none;">🏠 <?php echo t('latest'); ?></a></li>
          <!-- Regions dropdown -->
          <li class="nav__cat-item nav__regions">
            <a href="province.php" style="color:inherit;text-decoration:none;">📍 <?php echo t('regions'); ?> ▾</a>
            <div class="regions-menu">
              <a class="regions-menu__all" href="province.php"><?php echo t('all_regions'); ?></a>
              <div class="regions-menu__grid">
                <?php foreach ($pm_provinces_nav as $prov): ?>
                <a href="province.php?slug=<?php echo urlencode($prov['slug']); ?>"><?php echo htmlspecialchars(pm_name($prov)); ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          </li>
          <?php foreach ($categories as $cat): ?>
          <li class="nav__cat-item" data-category="<?php echo $cat['slug']; ?>"><a href="category.php?slug=<?php echo urlencode($cat['slug']); ?>" style="color:inherit;text-decoration:none;"><?php echo htmlspecialchars(pm_name($cat)); ?></a></li>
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

  <!-- ========== HERO SECTION ========== -->
  <section class="hero">
    <div class="container">
      <div class="hero__grid">
        <!-- Main Hero Article -->
        <?php if ($hero_main): ?>
        <article class="hero__main animate-fade-in-up" onclick="window.location.href='article.php?slug=<?php echo urlencode($hero_main['slug']); ?>'">
          <img src="<?php echo htmlspecialchars($hero_main['image_path'] ?: 'assets/hero-politik.png'); ?>" alt="<?php echo htmlspecialchars($hero_main['title']); ?>" class="hero__main-img" loading="eager">
          <div class="hero__main-overlay">
            <div class="hero__main-content">
              <span class="badge badge--accent">🔥 <?php echo t('top_story'); ?></span>
              <h1 class="headline headline--hero"><?php echo htmlspecialchars($hero_main['title']); ?></h1>
              <p class="hero__excerpt"><?php echo htmlspecialchars(mb_substr(strip_tags($hero_main['content']), 0, 150)) . '...'; ?></p>
              <div class="meta meta--light">
                <span><?php echo htmlspecialchars(pm_pick($hero_main['category_name'], $hero_main['category_name_id'])); ?></span>
                <span class="meta__dot"></span>
                <span><?php echo pm_date_short($hero_main['published_at']); ?></span>
              </div>
            </div>
          </div>
        </article>
        <?php else: ?>
        <article class="hero__main animate-fade-in-up">
            <img src="assets/hero-politik.png" alt="Top Story" class="hero__main-img" loading="eager">
            <div class="hero__main-overlay">
              <div class="hero__main-content">
                <span class="badge badge--accent">🔥 <?php echo t('top_story'); ?></span>
                <h1 class="headline headline--hero"><?php echo t('no_top_story'); ?></h1>
                <p class="hero__excerpt"><?php echo t('mark_hero_hint'); ?></p>
              </div>
            </div>
        </article>
        <?php endif; ?>

        <!-- Side Hero Articles -->
        <div class="hero__side">
          <?php if (!empty($hero_sides)): ?>
            <?php foreach ($hero_sides as $idx => $side): ?>
            <article class="hero__side-card animate-fade-in-up delay-<?php echo $idx + 1; ?>" onclick="window.location.href='article.php?slug=<?php echo urlencode($side['slug']); ?>'">
              <img src="<?php echo htmlspecialchars($side['image_path'] ?: 'assets/hero-ekonomi.png'); ?>" alt="<?php echo htmlspecialchars($side['title']); ?>" class="hero__side-img" loading="eager">
              <div class="hero__side-overlay">
                <span class="badge badge--secondary"><?php echo htmlspecialchars(pm_pick($side['category_name'], $side['category_name_id'])); ?></span>
                <h2 class="headline headline--side"><?php echo htmlspecialchars($side['title']); ?></h2>
                <div class="meta meta--light">
                  <span><?php echo pm_date_short($side['published_at']); ?></span>
                </div>
              </div>
            </article>
            <?php endforeach; ?>
            <?php // If only 1 side article, add another slot ?>
            <?php if (count($hero_sides) < 2): ?>
            <article class="hero__side-card animate-fade-in-up delay-2">
              <img src="assets/hero-teknologi.png" alt="News" class="hero__side-img" loading="eager">
              <div class="hero__side-overlay">
                <span class="badge badge--secondary"><?php echo t('latest'); ?></span>
                <h2 class="headline headline--side"><?php echo t('more_news_coming_soon'); ?></h2>
              </div>
            </article>
            <?php endif; ?>
          <?php else: ?>
            <article class="hero__side-card animate-fade-in-up delay-1">
              <img src="assets/hero-ekonomi.png" alt="News" class="hero__side-img" loading="eager">
              <div class="hero__side-overlay">
                <span class="badge badge--secondary"><?php echo t('latest'); ?></span>
                <h2 class="headline headline--side"><?php echo t('news_coming_soon'); ?></h2>
              </div>
            </article>
            <article class="hero__side-card animate-fade-in-up delay-2">
              <img src="assets/hero-teknologi.png" alt="News" class="hero__side-img" loading="eager">
              <div class="hero__side-overlay">
                <span class="badge badge--secondary"><?php echo t('latest'); ?></span>
                <h2 class="headline headline--side"><?php echo t('news_coming_soon'); ?></h2>
              </div>
            </article>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== MAIN CONTENT ========== -->
  <section class="content">
    <div class="container">
      <div class="content__grid">

        <!-- Left: News Sections -->
        <main>

          <!-- Latest News Section -->
          <div class="news-section">
            <h2 class="headline headline--section"><?php echo t('latest_news'); ?></h2>
            <div class="news-grid">
              <?php foreach ($latest_news as $idx => $news): ?>
              <article class="news-card <?php echo $idx > 0 ? 'animate-fade-in-up delay-'.$idx : 'animate-fade-in-up'; ?>" onclick="window.location.href='article.php?slug=<?php echo urlencode($news['slug']); ?>'">
                <div class="news-card__img-wrapper">
                  <img src="<?php echo htmlspecialchars($news['image_path'] ?: 'assets/hero-teknologi.png'); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="news-card__img" loading="lazy">
                  <span class="news-card__badge badge badge--info"><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                </div>
                <div class="news-card__body">
                  <h3 class="headline headline--card"><?php echo htmlspecialchars($news['title']); ?></h3>
                  <p class="news-card__excerpt"><?php echo htmlspecialchars(mb_substr(strip_tags($news['content']), 0, 100)) . '...'; ?></p>
                  <div class="meta">
                    <span><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                    <span class="meta__dot"></span>
                    <span><?php echo pm_date_short($news['published_at'], true); ?></span>
                  </div>
                </div>
              </article>
              <?php endforeach; ?>

              <?php if(empty($latest_news)): ?>
              <p><?php echo t('no_news_published'); ?></p>
              <?php endif; ?>
            </div>
          </div>

          <?php if (!empty($politik_news)): ?>
          <!-- Politics Section -->
          <div class="news-section">
            <h2 class="headline headline--section"><?php echo t('sec_politics'); ?></h2>
            <div class="news-grid">
              <?php foreach ($politik_news as $idx => $news): ?>
              <article class="news-card <?php echo $idx > 0 ? 'animate-fade-in-up delay-'.$idx : 'animate-fade-in-up'; ?>" onclick="window.location.href='article.php?slug=<?php echo urlencode($news['slug']); ?>'">
                <div class="news-card__img-wrapper">
                  <img src="<?php echo htmlspecialchars($news['image_path'] ?: 'assets/hero-politik.png'); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="news-card__img" loading="lazy">
                  <span class="news-card__badge badge badge--accent"><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                </div>
                <div class="news-card__body">
                  <h3 class="headline headline--card"><?php echo htmlspecialchars($news['title']); ?></h3>
                  <p class="news-card__excerpt"><?php echo htmlspecialchars(mb_substr(strip_tags($news['content']), 0, 100)) . '...'; ?></p>
                  <div class="meta">
                    <span><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                    <span class="meta__dot"></span>
                    <span><?php echo pm_date_short($news['published_at']); ?></span>
                  </div>
                </div>
              </article>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <?php if (!empty($ekonomi_news)): ?>
          <!-- Economy & Business Section -->
          <div class="news-section">
            <h2 class="headline headline--section"><?php echo t('sec_economy'); ?></h2>
            <div class="news-grid">
              <?php foreach ($ekonomi_news as $idx => $news): ?>
              <article class="news-card <?php echo $idx > 0 ? 'animate-fade-in-up delay-'.$idx : 'animate-fade-in-up'; ?>" onclick="window.location.href='article.php?slug=<?php echo urlencode($news['slug']); ?>'">
                <div class="news-card__img-wrapper">
                  <img src="<?php echo htmlspecialchars($news['image_path'] ?: 'assets/hero-ekonomi.png'); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="news-card__img" loading="lazy">
                  <span class="news-card__badge badge badge--secondary"><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                </div>
                <div class="news-card__body">
                  <h3 class="headline headline--card"><?php echo htmlspecialchars($news['title']); ?></h3>
                  <p class="news-card__excerpt"><?php echo htmlspecialchars(mb_substr(strip_tags($news['content']), 0, 100)) . '...'; ?></p>
                  <div class="meta">
                    <span><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                    <span class="meta__dot"></span>
                    <span><?php echo pm_date_short($news['published_at']); ?></span>
                  </div>
                </div>
              </article>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <?php if (!empty($hiburan_news)): ?>
          <!-- Entertainment Section -->
          <div class="news-section">
            <h2 class="headline headline--section"><?php echo t('sec_entertainment'); ?></h2>
            <div class="news-grid">
              <?php foreach ($hiburan_news as $idx => $news): ?>
              <article class="news-card <?php echo $idx > 0 ? 'animate-fade-in-up delay-'.$idx : 'animate-fade-in-up'; ?>" onclick="window.location.href='article.php?slug=<?php echo urlencode($news['slug']); ?>'">
                <div class="news-card__img-wrapper">
                  <img src="<?php echo htmlspecialchars($news['image_path'] ?: 'assets/hero-hiburan.png'); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="news-card__img" loading="lazy">
                  <span class="news-card__badge badge badge--glass"><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                </div>
                <div class="news-card__body">
                  <h3 class="headline headline--card"><?php echo htmlspecialchars($news['title']); ?></h3>
                  <p class="news-card__excerpt"><?php echo htmlspecialchars(mb_substr(strip_tags($news['content']), 0, 100)) . '...'; ?></p>
                  <div class="meta">
                    <span><?php echo htmlspecialchars(pm_pick($news['category_name'], $news['category_name_id'])); ?></span>
                    <span class="meta__dot"></span>
                    <span><?php echo pm_date_short($news['published_at']); ?></span>
                  </div>
                </div>
              </article>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

        </main>

        <!-- Right: Sidebar -->
        <aside class="sidebar">

          <!-- Weather Widget -->
          <div class="sidebar__widget">
            <h3 class="sidebar__title"><span class="icon">🌤️</span> <?php echo t('todays_weather'); ?></h3>
            <div class="weather">
              <div class="weather__icon">⛅</div>
              <div class="weather__info">
                <div class="weather__temp">31°C</div>
                <div class="weather__desc"><?php echo t('partly_cloudy'); ?></div>
                <div class="weather__location">Jakarta, Indonesia</div>
              </div>
            </div>
          </div>

          <!-- Trending Widget -->
          <div class="sidebar__widget">
            <h3 class="sidebar__title"><span class="icon">🔥</span> <?php echo t('trending_now'); ?></h3>

            <?php foreach ($trending_news as $idx => $trend): ?>
            <div class="trending-item" onclick="window.location.href='article.php?slug=<?php echo urlencode($trend['slug']); ?>'" style="cursor: pointer;">
              <span class="trending-item__rank"><?php echo str_pad($idx + 1, 2, '0', STR_PAD_LEFT); ?></span>
              <div class="trending-item__content">
                <div class="trending-item__title"><?php echo htmlspecialchars($trend['title']); ?></div>
                <div class="trending-item__meta"><?php echo htmlspecialchars(pm_pick($trend['category_name'], $trend['category_name_id'])); ?> • <?php echo number_format($trend['views']); ?> <?php echo t('reads'); ?></div>
              </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($trending_news)): ?>
            <p style="font-size: 0.9rem; color: #666;"><?php echo t('no_trending'); ?></p>
            <?php endif; ?>
          </div>

          <!-- Editor Picks -->
          <div class="sidebar__widget">
            <h3 class="sidebar__title"><span class="icon">⭐</span> <?php echo t('editors_picks'); ?></h3>

            <?php foreach ($editor_picks as $pick): ?>
            <div class="news-card--mini" onclick="window.location.href='article.php?slug=<?php echo urlencode($pick['slug']); ?>'" style="cursor: pointer;">
              <div class="news-card__thumb">
                <img src="<?php echo htmlspecialchars($pick['image_path'] ?: 'assets/hero-teknologi.png'); ?>" alt="<?php echo htmlspecialchars($pick['title']); ?>" loading="lazy">
              </div>
              <div>
                <h4 class="headline headline--card"><?php echo htmlspecialchars($pick['title']); ?></h4>
                <div class="meta">
                  <span><?php echo htmlspecialchars(pm_pick($pick['category_name'], $pick['category_name_id'])); ?></span>
                  <span class="meta__dot"></span>
                  <span><?php echo pm_date_short($pick['published_at']); ?></span>
                </div>
              </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($editor_picks)): ?>
            <p style="font-size: 0.9rem; color: #666;"><?php echo t('no_editor_picks'); ?></p>
            <?php endif; ?>

          </div>

          <!-- Newsletter -->
          <div class="sidebar__widget newsletter">
            <h3 class="sidebar__title"><span class="icon">📬</span> <?php echo t('daily_newsletter'); ?></h3>
            <p class="newsletter__text"><?php echo t('newsletter_text'); ?></p>
            <form class="newsletter__form" onsubmit="event.preventDefault(); alert('<?php echo t('newsletter_thanks'); ?>');">
              <input type="email" class="newsletter__input" placeholder="<?php echo t('email_placeholder'); ?>" required>
              <button type="submit" class="newsletter__btn"><?php echo t('subscribe_free'); ?> →</button>
            </form>
          </div>

        </aside>

      </div>
    </div>
  </section>

  <!-- ========== VIDEO SECTION ========== -->
  <section class="video-section">
    <div class="container">
      <h2 class="headline headline--section">📹 <?php echo t('news_videos'); ?></h2>
      <div class="video-grid">

        <!-- Main Video -->
        <div class="video-card">
          <div class="video-card__img-wrapper">
            <img src="assets/hero-politik.png" alt="Featured news video" class="video-card__img" loading="lazy">
            <div class="video-card__play">
              <div class="video-card__play-btn">▶</div>
            </div>
            <span class="video-card__duration">12:45</span>
          </div>
          <div class="video-card__info">
            <span class="badge badge--accent" style="margin-bottom:var(--space-sm)"><?php echo t('exclusive'); ?></span>
            <h3 class="headline headline--card">Exclusive Interview: The President on the Vision for Indonesia 2045 and Global Challenges</h3>
            <div class="meta">
              <span>Video</span>
              <span class="meta__dot"></span>
              <span>125K views</span>
              <span class="meta__dot"></span>
              <span><?php echo t('today'); ?></span>
            </div>
          </div>
        </div>

        <!-- Video List -->
        <div class="video-list">

          <div class="video-list-item">
            <div class="video-list-item__thumb">
              <img src="assets/hero-olahraga.png" alt="Sports video" loading="lazy">
              <div class="video-list-item__play">
                <div class="video-list-item__play-icon">▶</div>
              </div>
            </div>
            <div>
              <h4 class="video-list-item__title">Highlights: The Best Goals of Indonesia's National Team at the 2026 Asian Cup</h4>
              <div class="meta">
                <span>8:32</span>
                <span class="meta__dot"></span>
                <span>89K views</span>
              </div>
            </div>
          </div>

          <div class="video-list-item">
            <div class="video-list-item__thumb">
              <img src="assets/hero-teknologi.png" alt="Technology video" loading="lazy">
              <div class="video-list-item__play">
                <div class="video-list-item__play-icon">▶</div>
              </div>
            </div>
            <div>
              <h4 class="video-list-item__title">Virtual Tour: Inside the Advanced National AI Center in Nusantara</h4>
              <div class="meta">
                <span>15:20</span>
                <span class="meta__dot"></span>
                <span>67K views</span>
              </div>
            </div>
          </div>

          <div class="video-list-item">
            <div class="video-list-item__thumb">
              <img src="assets/hero-ekonomi.png" alt="Economy video" loading="lazy">
              <div class="video-list-item__play">
                <div class="video-list-item__play-icon">▶</div>
              </div>
            </div>
            <div>
              <h4 class="video-list-item__title">Analysis: Why the Stock Index Keeps Hitting Records and What It Means for Investors</h4>
              <div class="meta">
                <span>10:15</span>
                <span class="meta__dot"></span>
                <span>45K views</span>
              </div>
            </div>
          </div>

          <div class="video-list-item">
            <div class="video-list-item__thumb">
              <img src="assets/hero-hiburan.png" alt="Entertainment video" loading="lazy">
              <div class="video-list-item__play">
                <div class="video-list-item__play-icon">▶</div>
              </div>
            </div>
            <div>
              <h4 class="video-list-item__title">Behind the Scenes: An Indonesian Film's Journey to the Cannes Stage</h4>
              <div class="meta">
                <span>18:40</span>
                <span class="meta__dot"></span>
                <span>38K views</span>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer class="footer">
    <div class="container">
      <div class="footer__grid">

        <!-- Brand Column -->
        <div class="footer__brand">
          <div class="footer__logo">
            <div class="footer__logo-icon">PM</div>
            <span class="footer__logo-name">PERDANA MENTRI</span>
          </div>
          <p class="footer__desc"><?php echo t('footer_desc'); ?></p>
          <div class="footer__social">
            <?php foreach (pm_social_links() as $s): ?>
            <a href="<?php echo htmlspecialchars($s['url']); ?>" class="footer__social-link" aria-label="<?php echo htmlspecialchars($s['platform']); ?>"<?php echo ($s['url'] !== '' && $s['url'] !== '#') ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo pm_social_icon($s['icon']); ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Categories -->
        <div>
          <h4 class="footer__col-title"><?php echo t('footer_categories'); ?></h4>
          <ul class="footer__links">
            <?php foreach ($categories as $cat): ?>
            <li><a href="category.php?slug=<?php echo urlencode($cat['slug']); ?>" class="footer__link"><?php echo htmlspecialchars(pm_name($cat)); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Services -->
        <div>
          <h4 class="footer__col-title"><?php echo t('footer_services'); ?></h4>
          <ul class="footer__links">
            <li><a href="#" class="footer__link"><?php echo t('editorial'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('cyber_guidelines'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('advertise'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('newsletter'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('rss_feed'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('careers'); ?></a></li>
          </ul>
        </div>

        <!-- About -->
        <div>
          <h4 class="footer__col-title"><?php echo t('footer_about'); ?></h4>
          <ul class="footer__links">
            <li><a href="#" class="footer__link"><?php echo t('about_us'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('contact'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('privacy_policy'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('terms_conditions'); ?></a></li>
            <li><a href="#" class="footer__link"><?php echo t('sitemap'); ?></a></li>
          </ul>
        </div>

      </div>

      <!-- Footer Bottom -->
      <div class="footer__bottom">
        <span>© 2026 PerdanaMentri.com — <?php echo t('all_rights'); ?></span>
        <div class="footer__bottom-links">
          <a href="#"><?php echo t('privacy_policy'); ?></a>
          <a href="#"><?php echo t('terms_of_service'); ?></a>
          <a href="#"><?php echo t('sitemap'); ?></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- ========== BACK TO TOP ========== -->
  <button class="back-to-top" id="backToTop" aria-label="<?php echo t('aria_back_top'); ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

  <script src="script.js?v=<?php echo filemtime(__DIR__ . '/script.js'); ?>"></script>
</body>
</html>
