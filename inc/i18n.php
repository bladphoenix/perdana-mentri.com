<?php
/* =====================================================================
   inc/i18n.php — Bilingual (ID / EN) helper for Perdana Mentri
   Include this at the very TOP of every public page (before any output),
   right after admin/config/db.php.
   ===================================================================== */

if (!defined('PM_I18N_LOADED')) {
    define('PM_I18N_LOADED', true);

    // ---- Resolve & persist the active language -----------------------
    // Priority: ?lang=xx (also stored to a cookie) > cookie > default 'en'
    if (!function_exists('pm_lang')) {
        function pm_lang() {
            static $lang = null;
            if ($lang !== null) return $lang;

            $allowed = ['en', 'id'];
            if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
                $lang = $_GET['lang'];
                // 30 days, site-wide
                setcookie('pm_lang', $lang, time() + 60 * 60 * 24 * 30, '/');
                $_COOKIE['pm_lang'] = $lang;
            } elseif (isset($_COOKIE['pm_lang']) && in_array($_COOKIE['pm_lang'], $allowed, true)) {
                $lang = $_COOKIE['pm_lang'];
            } else {
                $lang = 'en';
            }
            return $lang;
        }
    }

    // ---- Build a URL to the current page in another language ----------
    if (!function_exists('pm_lang_url')) {
        function pm_lang_url($target) {
            $uri  = $_SERVER['REQUEST_URI'] ?? 'index.php';
            $path = parse_url($uri, PHP_URL_PATH) ?: 'index.php';
            $qs   = parse_url($uri, PHP_URL_QUERY) ?: '';
            parse_str($qs, $params);
            $params['lang'] = $target;
            return htmlspecialchars($path . '?' . http_build_query($params), ENT_QUOTES);
        }
    }

    // ---- Pick a value by language (e.g. category / province names) ----
    if (!function_exists('pm_pick')) {
        function pm_pick($en, $id) {
            return (pm_lang() === 'id' && $id !== null && $id !== '') ? $id : $en;
        }
    }
    // Row helper: expects columns `name` (EN) and `name_id` (ID)
    if (!function_exists('pm_name')) {
        function pm_name($row) {
            $id = $row['name_id'] ?? null;
            return pm_pick($row['name'] ?? '', $id);
        }
    }

    // ---- Translate a UI string key -----------------------------------
    // t('key') or t('key', $arg1, ...) for %s placeholders
    if (!function_exists('t')) {
        function t($key) {
            global $PM_I18N;
            $lang = pm_lang();
            $val = $PM_I18N[$key][$lang] ?? ($PM_I18N[$key]['en'] ?? $key);
            $args = array_slice(func_get_args(), 1);
            if ($args) {
                return vsprintf($val, $args);
            }
            return $val;
        }
    }

    // ---- Localized month / day tables --------------------------------
    $PM_MONTHS = [
        'en' => ['', 'January','February','March','April','May','June','July','August','September','October','November','December'],
        'id' => ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
    ];
    $PM_MONTHS_SHORT = [
        'en' => ['', 'Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        'id' => ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
    ];
    $PM_DAYS = [
        'en' => ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
        'id' => ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
    ];

    // Short date: "02 Jul 2026" (+ optional " 14:30")
    if (!function_exists('pm_date_short')) {
        function pm_date_short($datetime, $withTime = false) {
            global $PM_MONTHS_SHORT;
            $lang = pm_lang();
            $ts = strtotime($datetime);
            if ($ts === false) return '';
            $out = date('d', $ts) . ' ' . $PM_MONTHS_SHORT[$lang][(int)date('n', $ts)] . ' ' . date('Y', $ts);
            if ($withTime) $out .= ' ' . date('H:i', $ts);
            return $out;
        }
    }
    // Long dateline: "Thursday, July 2, 2026 14:30"
    if (!function_exists('pm_dateline')) {
        function pm_dateline($datetime) {
            global $PM_MONTHS, $PM_DAYS;
            $lang = pm_lang();
            $ts = strtotime($datetime);
            if ($ts === false) return '';
            $day = $PM_DAYS[$lang][(int)date('w', $ts)];
            $mon = $PM_MONTHS[$lang][(int)date('n', $ts)];
            if ($lang === 'id') {
                return $day . ', ' . (int)date('d', $ts) . ' ' . $mon . ' ' . date('Y', $ts) . ' ' . date('H:i', $ts);
            }
            return $day . ', ' . $mon . ' ' . (int)date('d', $ts) . ', ' . date('Y', $ts) . ' ' . date('h:i A', $ts);
        }
    }

    // Relative time: "3 hours ago" / "3 jam lalu"
    if (!function_exists('pm_time_ago')) {
        function pm_time_ago($datetime) {
            $now = new DateTime();
            $past = new DateTime($datetime);
            $diff = $now->diff($past);
            if ($diff->y > 0) return t('ago_fmt', $diff->y, $diff->y == 1 ? t('unit_year') : t('unit_years'));
            if ($diff->m > 0) return t('ago_fmt', $diff->m, $diff->m == 1 ? t('unit_month') : t('unit_months'));
            if ($diff->d > 0) {
                if ($diff->d == 1) return t('yesterday');
                return t('ago_fmt', $diff->d, t('unit_days'));
            }
            if ($diff->h > 0) return t('ago_fmt', $diff->h, $diff->h == 1 ? t('unit_hour') : t('unit_hours'));
            if ($diff->i > 0) return t('ago_fmt', $diff->i, $diff->i == 1 ? t('unit_minute') : t('unit_minutes'));
            return t('just_now');
        }
    }

    // ---- The dictionary ----------------------------------------------
    $PM_I18N = [
        // language switcher
        'lang_id' => ['en' => 'ID', 'id' => 'ID'],
        'lang_en' => ['en' => 'EN', 'id' => 'EN'],

        // nav / chrome
        'tagline'          => ['en' => 'Trusted News Portal', 'id' => 'Portal Berita Terpercaya'],
        'aria_search'      => ['en' => 'Search news', 'id' => 'Cari berita'],
        'aria_theme'       => ['en' => 'Toggle theme', 'id' => 'Ganti tema'],
        'aria_menu'        => ['en' => 'Menu', 'id' => 'Menu'],
        'aria_close_menu'  => ['en' => 'Close menu', 'id' => 'Tutup menu'],
        'aria_back_top'    => ['en' => 'Back to top', 'id' => 'Kembali ke atas'],
        'aria_lang'        => ['en' => 'Change language', 'id' => 'Ganti bahasa'],
        'home'             => ['en' => 'Home', 'id' => 'Beranda'],
        'latest'           => ['en' => 'Latest', 'id' => 'Terbaru'],
        'regions'          => ['en' => 'Regions', 'id' => 'Wilayah'],
        'all_regions'      => ['en' => 'All Regions', 'id' => 'Semua Wilayah'],
        'search_placeholder' => ['en' => 'Search news, topics, or keywords...', 'id' => 'Cari berita, topik, atau kata kunci...'],
        'press'            => ['en' => 'Press', 'id' => 'Tekan'],
        'to_close'         => ['en' => 'to close', 'id' => 'untuk menutup'],
        'breaking_news'    => ['en' => 'BREAKING NEWS', 'id' => 'BERITA TERKINI'],

        // hero
        'top_story'        => ['en' => 'Top Story', 'id' => 'Berita Utama'],
        'no_top_story'     => ['en' => 'No Top Story Yet', 'id' => 'Belum Ada Berita Utama'],
        'mark_hero_hint'   => ['en' => 'Mark an article as "Hero" in the admin panel to feature it here.', 'id' => 'Tandai artikel sebagai "Hero" di panel admin untuk menampilkannya di sini.'],
        'news_coming_soon' => ['en' => 'News coming soon', 'id' => 'Berita segera hadir'],
        'more_news_coming_soon' => ['en' => 'More news coming soon', 'id' => 'Berita lainnya segera hadir'],

        // homepage sections
        'latest_news'      => ['en' => 'Latest News', 'id' => 'Berita Terbaru'],
        'no_news_published'=> ['en' => 'No news has been published yet.', 'id' => 'Belum ada berita yang dipublikasikan.'],
        'sec_politics'     => ['en' => 'Politics & Government', 'id' => 'Politik & Pemerintahan'],
        'sec_economy'      => ['en' => 'Economy & Business', 'id' => 'Ekonomi & Bisnis'],
        'sec_entertainment'=> ['en' => 'Entertainment & Culture', 'id' => 'Hiburan & Budaya'],
        'regional_news'    => ['en' => 'Regional News', 'id' => 'Berita Daerah'],

        // sidebar
        'todays_weather'   => ['en' => "Today's Weather", 'id' => 'Cuaca Hari Ini'],
        'partly_cloudy'    => ['en' => 'Partly Cloudy', 'id' => 'Berawan Sebagian'],
        'trending_now'     => ['en' => 'Trending Now', 'id' => 'Trending Sekarang'],
        'no_trending'      => ['en' => 'No trending news yet.', 'id' => 'Belum ada berita trending.'],
        'editors_picks'    => ['en' => "Editor's Picks", 'id' => 'Pilihan Editor'],
        'no_editor_picks'  => ['en' => 'No editor picks yet.', 'id' => 'Belum ada pilihan editor.'],
        'daily_newsletter' => ['en' => 'Daily Newsletter', 'id' => 'Newsletter Harian'],
        'newsletter_text'  => ['en' => 'Get the most important news delivered straight to your inbox every morning. Free, no spam.', 'id' => 'Dapatkan rangkuman berita terpenting langsung di inbox Anda setiap pagi. Gratis, tanpa spam.'],
        'newsletter_short' => ['en' => 'Get a summary of the most important news delivered straight to your inbox.', 'id' => 'Dapatkan rangkuman berita terpenting langsung di inbox Anda.'],
        'newsletter_thanks'=> ['en' => 'Thank you for subscribing!', 'id' => 'Terima kasih telah berlangganan!'],
        'email_placeholder'=> ['en' => 'Enter your email', 'id' => 'Masukkan email Anda'],
        'subscribe_free'   => ['en' => 'Subscribe Free', 'id' => 'Berlangganan Gratis'],
        'all_categories'   => ['en' => 'All Categories', 'id' => 'Semua Kategori'],
        'reads'            => ['en' => 'reads', 'id' => 'dibaca'],
        'views'            => ['en' => 'views', 'id' => 'dibaca'],

        // videos
        'news_videos'      => ['en' => 'News Videos', 'id' => 'Video Berita'],
        'exclusive'        => ['en' => 'EXCLUSIVE', 'id' => 'EKSKLUSIF'],
        'today'            => ['en' => 'Today', 'id' => 'Hari ini'],

        // footer
        'footer_desc'      => ['en' => 'Your trusted source for the latest, most complete breaking news. Delivering accurate and balanced information to readers everywhere.', 'id' => 'Sumber terpercaya untuk berita terkini paling lengkap. Menyajikan informasi yang akurat dan berimbang untuk pembaca di mana saja.'],
        'footer_desc_short'=> ['en' => 'The most up-to-date, comprehensive, and trusted news portal.', 'id' => 'Portal berita terkini, terlengkap, dan terpercaya.'],
        'footer_categories'=> ['en' => 'Categories', 'id' => 'Kategori'],
        'footer_services'  => ['en' => 'Services', 'id' => 'Layanan'],
        'editorial'        => ['en' => 'Editorial', 'id' => 'Redaksi'],
        'editorial_team'   => ['en' => 'Editorial Team', 'id' => 'Tim Redaksi'],
        'cyber_guidelines' => ['en' => 'Cyber Media Guidelines', 'id' => 'Pedoman Media Siber'],
        'advertise'        => ['en' => 'Advertising', 'id' => 'Iklan'],
        'careers'          => ['en' => 'Careers', 'id' => 'Karir'],
        'newsletter'       => ['en' => 'Newsletter', 'id' => 'Newsletter'],
        'rss_feed'         => ['en' => 'RSS Feed', 'id' => 'RSS Feed'],
        'footer_about'     => ['en' => 'About', 'id' => 'Tentang'],
        'about_us'         => ['en' => 'About Us', 'id' => 'Tentang Kami'],
        'contact'          => ['en' => 'Contact', 'id' => 'Kontak'],
        'privacy_policy'   => ['en' => 'Privacy Policy', 'id' => 'Kebijakan Privasi'],
        'terms_conditions' => ['en' => 'Terms & Conditions', 'id' => 'Syarat & Ketentuan'],
        'terms_of_service' => ['en' => 'Terms of Service', 'id' => 'Syarat Layanan'],
        'sitemap'          => ['en' => 'Sitemap', 'id' => 'Peta Situs'],
        'all_rights'       => ['en' => 'All rights reserved.', 'id' => 'Seluruh hak cipta dilindungi.'],

        // category / province pages
        'news_word'        => ['en' => 'News', 'id' => 'Berita'],
        'articles_word'    => ['en' => 'Articles', 'id' => 'Artikel'],
        'cat_desc'         => ['en' => 'The latest and most trusted %s news', 'id' => 'Berita %s terkini dan terpercaya'],
        'category_not_found' => ['en' => 'Category Not Found', 'id' => 'Kategori Tidak Ditemukan'],
        'category_not_found_msg' => ['en' => 'Sorry, the category you are looking for was not found.', 'id' => 'Maaf, kategori yang Anda cari tidak ditemukan.'],
        'no_news_in_category' => ['en' => 'No news in this category yet', 'id' => 'Belum ada berita di kategori ini'],
        'back_to_home'     => ['en' => 'Back to Home', 'id' => 'Kembali ke Beranda'],
        'prev'             => ['en' => 'Prev', 'id' => 'Sebelumnya'],
        'next'             => ['en' => 'Next', 'id' => 'Berikutnya'],

        // province page
        'province_not_found' => ['en' => 'Region Not Found', 'id' => 'Wilayah Tidak Ditemukan'],
        'province_not_found_msg' => ['en' => 'Sorry, the region you are looking for was not found.', 'id' => 'Maaf, wilayah yang Anda cari tidak ditemukan.'],
        'no_news_in_province' => ['en' => 'No news from this region yet', 'id' => 'Belum ada berita dari wilayah ini'],
        'prov_desc'        => ['en' => 'The latest news from %s', 'id' => 'Berita terkini dari %s'],
        'all_provinces'    => ['en' => 'All Provinces', 'id' => 'Semua Provinsi'],
        'browse_by_region' => ['en' => 'Browse by Region', 'id' => 'Jelajahi per Wilayah'],
        'national'         => ['en' => 'National', 'id' => 'Nasional'],
        'province_label'   => ['en' => 'Province', 'id' => 'Provinsi'],

        // article page
        'related_news'     => ['en' => 'Related News', 'id' => 'Berita Terkait'],
        'click_to_enlarge' => ['en' => 'Click to enlarge', 'id' => 'Klik untuk perbesar'],
        'share'            => ['en' => 'Share', 'id' => 'Bagikan'],
        'share_article'    => ['en' => 'Share this article', 'id' => 'Bagikan artikel ini'],
        'copy_link'        => ['en' => 'Copy Link', 'id' => 'Salin Tautan'],
        'link_copied'      => ['en' => 'Link copied!', 'id' => 'Tautan disalin!'],
        'latest_updates'   => ['en' => 'Latest Updates', 'id' => 'Update Terbaru'],
        'page_not_found'   => ['en' => 'Page Not Found', 'id' => 'Halaman Tidak Ditemukan'],
        'page_not_found_msg' => ['en' => 'Sorry, the page you are looking for could not be found.', 'id' => 'Maaf, halaman yang Anda cari tidak dapat ditemukan.'],

        // relative time
        'ago_fmt'          => ['en' => '%d %s ago', 'id' => '%d %s lalu'],
        'just_now'         => ['en' => 'Just now', 'id' => 'Baru saja'],
        'yesterday'        => ['en' => 'Yesterday', 'id' => 'Kemarin'],
        'unit_year'        => ['en' => 'year', 'id' => 'tahun'],
        'unit_years'       => ['en' => 'years', 'id' => 'tahun'],
        'unit_month'       => ['en' => 'month', 'id' => 'bulan'],
        'unit_months'      => ['en' => 'months', 'id' => 'bulan'],
        'unit_day'         => ['en' => 'day', 'id' => 'hari'],
        'unit_days'        => ['en' => 'days', 'id' => 'hari'],
        'unit_hour'        => ['en' => 'hour', 'id' => 'jam'],
        'unit_hours'       => ['en' => 'hours', 'id' => 'jam'],
        'unit_minute'      => ['en' => 'minute', 'id' => 'menit'],
        'unit_minutes'     => ['en' => 'minutes', 'id' => 'menit'],
    ];

    // ---- Social links (footer) ---------------------------------------
    // Active social links, managed in Admin » Social Media. Defensive so
    // pages still render if the social_links table has not been created yet.
    if (!function_exists('pm_social_links')) {
        function pm_social_links() {
            global $pdo;
            static $links = null;
            if ($links !== null) return $links;
            $links = [];
            try {
                if (isset($pdo)) {
                    $links = $pdo->query(
                        "SELECT platform, icon, url FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC, id ASC"
                    )->fetchAll();
                }
            } catch (\Throwable $e) {
                $links = [];
            }
            return $links;
        }
    }

    // Returns the inline SVG markup for a social icon key (unescaped — echo directly).
    if (!function_exists('pm_social_icon')) {
        function pm_social_icon($key) {
            $icons = [
                'facebook'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
                'twitter'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
                'instagram' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
                'youtube'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
                'tiktok'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 0010.86 4.48V13a8.28 8.28 0 005.58 2.15V11.7a4.83 4.83 0 01-3.77-1.63V6.69h3.77z"/></svg>',
                'linkedin'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.24 8h4.52v14H.24V8zm7.5 0h4.33v1.91h.06c.6-1.14 2.08-2.34 4.28-2.34 4.58 0 5.42 3.01 5.42 6.93V22h-4.52v-6.6c0-1.57-.03-3.6-2.19-3.6-2.19 0-2.53 1.71-2.53 3.48V22H7.74V8z"/></svg>',
                'whatsapp'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35zM12 2a10 10 0 00-8.6 15.05L2 22l5.05-1.32A10 10 0 1012 2z"/></svg>',
                'telegram'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M21.94 4.9L18.9 19.24c-.23 1.01-.83 1.26-1.68.79l-4.64-3.42-2.24 2.15c-.25.25-.46.46-.94.46l.33-4.73L18.6 6.4c.37-.33-.08-.51-.57-.18L6.9 13.35l-4.66-1.46c-1.01-.32-1.03-1.01.21-1.5l18.22-7.02c.84-.31 1.58.2 1.27 1.53z"/></svg>',
                'link'      => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>',
            ];
            return $icons[$key] ?? $icons['link'];
        }
    }
    // Icon keys available in the admin Social Media form.
    $PM_SOCIAL_ICONS = ['facebook', 'twitter', 'instagram', 'youtube', 'tiktok', 'linkedin', 'whatsapp', 'telegram', 'link'];

    // Resolve the language now (BEFORE any HTML output) so the ?lang cookie
    // can be set without "headers already sent". Pages include this file in
    // their top PHP block, before echoing anything.
    pm_lang();

    // Fetch the province list once (used by the Regions dropdown & mobile menu).
    // $pdo must already be available (db.php included before this file).
    if (!isset($pm_provinces_nav)) {
        $pm_provinces_nav = [];
        try {
            if (isset($pdo)) {
                $pm_provinces_nav = $pdo->query("SELECT id, name, name_id, slug FROM provinces ORDER BY name ASC")->fetchAll();
            }
        } catch (\Throwable $e) {
            $pm_provinces_nav = [];
        }
    }
}
?>
