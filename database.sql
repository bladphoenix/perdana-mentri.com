-- =================================================================
-- Perdana Mentri — Bilingual (ID/EN) news portal + 38 Indonesian provinces
-- Complete Schema + Data — single-file import (all 5 tables incl. social_links)
-- Generated: 2026-07-02
--
-- HOW TO IMPORT (any hosting): in phpMyAdmin, FIRST click/select your target
-- database in the left sidebar, THEN use the Import tab and import this file.
-- It imports into whatever database you selected — no fixed database name.
-- (This is a fresh schema + sample content; to migrate your REAL data, export
--  your live database from the old host instead of using this template.)
-- =================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- NOTE: no CREATE DATABASE / USE here on purpose, so this file imports into the
-- database you select in phpMyAdmin (portable across hosts and DB names).

-- Drop old tables so the import is safe (no duplicate errors)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `provinces`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `social_links`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Table: categories  (name = English, name_id = Indonesian)
-- --------------------------------------------------------

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `name_id` varchar(100) DEFAULT NULL,
  `slug` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`id`, `name`, `name_id`, `slug`) VALUES
(1, 'Politics', 'Politik', 'politics'),
(2, 'Economy', 'Ekonomi', 'economy'),
(3, 'Technology', 'Teknologi', 'technology'),
(4, 'Sports', 'Olahraga', 'sports'),
(5, 'Entertainment', 'Hiburan', 'entertainment'),
(6, 'World', 'Internasional', 'world'),
(7, 'Health', 'Kesehatan', 'health'),
(8, 'Education', 'Pendidikan', 'education'),
(9, 'Lifestyle', 'Gaya Hidup', 'lifestyle');


-- --------------------------------------------------------
-- Table: provinces  (38 provinces of Indonesia)
-- name = English label, name_id = Indonesian official name
-- --------------------------------------------------------

CREATE TABLE `provinces` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `name_id` varchar(100) DEFAULT NULL,
  `slug` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `provinces` (`id`, `name`, `name_id`, `slug`) VALUES
(1, 'Aceh', 'Aceh', 'aceh'),
(2, 'North Sumatra', 'Sumatera Utara', 'sumatera-utara'),
(3, 'West Sumatra', 'Sumatera Barat', 'sumatera-barat'),
(4, 'Riau', 'Riau', 'riau'),
(5, 'Jambi', 'Jambi', 'jambi'),
(6, 'South Sumatra', 'Sumatera Selatan', 'sumatera-selatan'),
(7, 'Bengkulu', 'Bengkulu', 'bengkulu'),
(8, 'Lampung', 'Lampung', 'lampung'),
(9, 'Bangka Belitung Islands', 'Kepulauan Bangka Belitung', 'kepulauan-bangka-belitung'),
(10, 'Riau Islands', 'Kepulauan Riau', 'kepulauan-riau'),
(11, 'Jakarta', 'DKI Jakarta', 'dki-jakarta'),
(12, 'West Java', 'Jawa Barat', 'jawa-barat'),
(13, 'Central Java', 'Jawa Tengah', 'jawa-tengah'),
(14, 'Yogyakarta', 'DI Yogyakarta', 'di-yogyakarta'),
(15, 'East Java', 'Jawa Timur', 'jawa-timur'),
(16, 'Banten', 'Banten', 'banten'),
(17, 'Bali', 'Bali', 'bali'),
(18, 'West Nusa Tenggara', 'Nusa Tenggara Barat', 'nusa-tenggara-barat'),
(19, 'East Nusa Tenggara', 'Nusa Tenggara Timur', 'nusa-tenggara-timur'),
(20, 'West Kalimantan', 'Kalimantan Barat', 'kalimantan-barat'),
(21, 'Central Kalimantan', 'Kalimantan Tengah', 'kalimantan-tengah'),
(22, 'South Kalimantan', 'Kalimantan Selatan', 'kalimantan-selatan'),
(23, 'East Kalimantan', 'Kalimantan Timur', 'kalimantan-timur'),
(24, 'North Kalimantan', 'Kalimantan Utara', 'kalimantan-utara'),
(25, 'North Sulawesi', 'Sulawesi Utara', 'sulawesi-utara'),
(26, 'Central Sulawesi', 'Sulawesi Tengah', 'sulawesi-tengah'),
(27, 'South Sulawesi', 'Sulawesi Selatan', 'sulawesi-selatan'),
(28, 'Southeast Sulawesi', 'Sulawesi Tenggara', 'sulawesi-tenggara'),
(29, 'Gorontalo', 'Gorontalo', 'gorontalo'),
(30, 'West Sulawesi', 'Sulawesi Barat', 'sulawesi-barat'),
(31, 'Maluku', 'Maluku', 'maluku'),
(32, 'North Maluku', 'Maluku Utara', 'maluku-utara'),
(33, 'Papua', 'Papua', 'papua'),
(34, 'West Papua', 'Papua Barat', 'papua-barat'),
(35, 'South Papua', 'Papua Selatan', 'papua-selatan'),
(36, 'Central Papua', 'Papua Tengah', 'papua-tengah'),
(37, 'Highland Papua', 'Papua Pegunungan', 'papua-pegunungan'),
(38, 'Southwest Papua', 'Papua Barat Daya', 'papua-barat-daya');


-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- NOTE: password hash below is the SAME as your existing perdanamentri.com admin login.
-- Username: admin  |  Password: (same password you already use on perdanamentri.com)
INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$12$QNo2XrR9L9t5SEHQjHtK4O1f0FXpzsLp.0mC0fcMktKtOGq.W6pCa', '2026-07-02 08:00:00');


-- --------------------------------------------------------
-- Table: social_links  (footer social icons — manage in Admin » Social Media)
-- --------------------------------------------------------

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform` varchar(50) NOT NULL,
  `icon` varchar(30) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '#',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `social_links` (`id`, `platform`, `icon`, `url`, `sort_order`, `is_active`) VALUES
(1, 'Facebook', 'facebook', '#', 1, 1),
(2, 'X (Twitter)', 'twitter', '#', 2, 1),
(3, 'Instagram', 'instagram', '#', 3, 1),
(4, 'YouTube', 'youtube', '#', 4, 1),
(5, 'TikTok', 'tiktok', '#', 5, 1);


-- --------------------------------------------------------
-- Table: articles  (province_id links a story to a province; NULL = national)
-- --------------------------------------------------------

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `province_id` int(11) DEFAULT NULL,
  `is_breaking` tinyint(1) DEFAULT 0,
  `is_hero` tinyint(1) DEFAULT 0,
  `is_trending` tinyint(1) DEFAULT 0,
  `is_editor_pick` tinyint(1) DEFAULT 0,
  `is_video` tinyint(1) DEFAULT 0,
  `video_duration` varchar(10) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `published_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `image_path`, `category_id`, `province_id`, `is_breaking`, `is_hero`, `is_trending`, `is_editor_pick`, `is_video`, `video_duration`, `views`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'President Signs Landmark Digital Economy Bill, Targeting a Regional Tech Hub by 2030', 'president-signs-landmark-digital-economy-bill', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; The President has officially signed the long-awaited Digital Economy Bill into law, establishing a comprehensive regulatory framework for startups, fintech, e-commerce, and artificial intelligence development across the country.</p><p>The government has allocated a national fund equivalent to 45 trillion in local currency to expand digital infrastructure, with the stated ambition of turning the nation into one of Southeast Asia leading technology hubs by 2030.</p><p>Officials say the new law prioritises data protection, cybersecurity standards, and a level playing field for both local innovators and international investors. Analysts welcomed the move, noting it could unlock thousands of high-skilled jobs in the coming years.</p>', 'assets/hero-politik.png', 1, 11, 1, 1, 1, 0, 0, NULL, 15202, '2026-06-30 08:00:00', '2026-06-30 09:00:00', '2026-06-30 09:00:00'),
(2, 'Stock Index Hits Record 8,250 as Foreign Investors Buy Net 210 Million in a Week', 'stock-index-hits-record-8250', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; The national benchmark stock index surged to an all-time high of 8,250, driven by strong performances in the banking and renewable energy sectors.</p><p>Market data showed foreign investors recorded net purchases of roughly 210 million over the past week, reflecting renewed confidence in the domestic economy.</p><p>Analysts attribute the rally to stable inflation, resilient household spending, and optimism surrounding recent digital economy reforms.</p>', 'assets/hero-ekonomi.png', 2, 11, 1, 0, 1, 0, 0, NULL, 9504, '2026-06-30 07:30:00', '2026-06-30 08:00:00', '2026-06-30 08:00:00'),
(3, 'National Team Makes History, Reaching the Asian Cup Final After a 30-Year Wait', 'national-team-reaches-asian-cup-final', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; A dramatic 2-1 victory over one of Asia strongest sides has carried the national team into the Asian Cup final for the first time in three decades.</p><p>The winning goal arrived deep into stoppage time, sparking celebrations among fans who packed public squares across the country.</p><p>Coaches and players dedicated the achievement to supporters, calling it the proudest moment for the national side in a generation.</p>', 'assets/hero-olahraga.png', 4, 11, 1, 0, 1, 0, 0, NULL, 12802, '2026-06-30 06:45:00', '2026-06-30 07:00:00', '2026-06-30 07:00:00'),
(4, 'Government Accelerates Nationwide Digital Infrastructure Rollout in Q3 2026', 'government-accelerates-digital-infrastructure-rollout', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; Entering the third quarter of 2026, the government has announced an acceleration of its national digital infrastructure programme to support the fast-growing digital economy.</p><p>The plan focuses on expanding inter-island fibre optic networks and building internationally certified data centres at several strategic locations, including a decentralised cloud computing ecosystem.</p><p>Officials emphasised that the goal is no longer basic connectivity, but high-quality, secure infrastructure that allows creative industries, technology developers, and small businesses to compete globally.</p>', 'assets/hero-teknologi.png', 3, NULL, 1, 0, 1, 0, 0, NULL, 8106, '2026-06-29 16:00:00', '2026-06-29 16:30:00', '2026-06-29 16:30:00'),
(5, 'Nation Launches 800 Million National AI Center in the New Capital', 'nation-launches-national-ai-center', '<p><strong>NUSANTARA, PerdanaMentri.com</strong> &ndash; The government has inaugurated a national artificial intelligence centre valued at roughly 800 million, set to become one of the largest facilities of its kind in the region.</p><p>The centre will focus on developing local-language AI models and practical solutions for agriculture and healthcare.</p><p>Researchers say the facility will also serve as a training ground for the next generation of local AI engineers.</p>', 'assets/hero-teknologi.png', 3, 23, 0, 0, 1, 1, 0, NULL, 8106, '2026-06-29 15:00:00', '2026-06-29 15:30:00', '2026-06-29 15:30:00'),
(6, 'Local Firm Completes Phase 3 Trial of the First Homegrown Dengue Vaccine', 'homegrown-dengue-vaccine-phase-3-trial', '<p><strong>BANDUNG, PerdanaMentri.com</strong> &ndash; A domestically produced dengue vaccine has demonstrated 89 percent efficacy in a Phase 3 clinical trial involving 15,000 volunteers across eight provinces.</p><p>The national drug authority is expected to grant a marketing licence by the end of 2026.</p><p>Health experts hailed the milestone as a major step toward reducing the burden of dengue during peak seasons.</p>', 'assets/hero-kesehatan.png', 7, 12, 0, 0, 1, 0, 0, NULL, 6904, '2026-06-29 13:00:00', '2026-06-29 13:30:00', '2026-06-29 13:30:00'),
(7, 'Regional Bloc Agrees to Launch a Shared Digital Currency for Cross-Border Trade', 'regional-bloc-shared-digital-currency', '<p><strong>SINGAPORE, PerdanaMentri.com</strong> &ndash; Ten member states have agreed to establish a shared central bank digital currency to facilitate more efficient cross-border trade within the region.</p><p>The initiative aims to cut transaction costs and reduce dependence on external payment networks.</p><p>Central bank governors said a pilot programme would begin next year in selected trade corridors.</p>', 'assets/hero-internasional.png', 6, NULL, 0, 0, 0, 0, 0, NULL, 4502, '2026-06-29 11:00:00', '2026-06-29 11:30:00', '2026-06-29 11:30:00'),
(8, 'Parliament Passes Five Priority Bills in the Final Session of 2026', 'parliament-passes-five-priority-bills', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; Lawmakers have passed five priority bills covering personal data protection, cybersecurity, renewable energy, worker welfare, and higher education reform.</p><p>Supporters say the package modernises the legal framework for a rapidly digitising economy.</p><p>The bills will take effect in stages over the next twelve months.</p>', 'assets/hero-politik.png', 1, 11, 0, 0, 0, 0, 0, NULL, 3202, '2026-06-29 09:00:00', '2026-06-29 09:30:00', '2026-06-29 09:30:00'),
(9, 'Foreign Minister Leads Pacific Conflict Mediation, Drawing International Praise', 'foreign-minister-leads-pacific-mediation', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; The Foreign Minister has once again taken a leading role in international diplomacy, successfully facilitating peace talks between disputing parties in the Pacific region.</p><p>Observers described the mediation as a demonstration of the country growing diplomatic influence.</p><p>Both sides agreed to a ceasefire and a framework for further negotiations.</p>', 'assets/hero-internasional.png', 6, 11, 0, 0, 0, 0, 0, NULL, 2100, '2026-06-29 07:00:00', '2026-06-29 07:30:00', '2026-06-29 07:30:00'),
(10, 'President Reshuffles Six Ministers, Focusing on the Green Economy', 'president-reshuffles-six-ministers', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; Six new ministers have been sworn in with a specific mandate to accelerate the energy transition and sustainable infrastructure development nationwide.</p><p>The reshuffle signals the administration renewed focus on green growth ahead of the next budget cycle.</p><p>Analysts say the new line-up brings technical expertise to key economic portfolios.</p>', 'assets/hero-politik.png', 1, 11, 0, 0, 0, 0, 0, NULL, 5403, '2026-06-28 20:00:00', '2026-06-28 20:30:00', '2026-06-28 20:30:00'),
(11, 'Central Bank Holds Benchmark Rate, Signaling Cautious Optimism for 2026', 'central-bank-holds-benchmark-rate', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; The central bank has kept its benchmark interest rate unchanged, citing stable inflation and steady economic growth.</p><p>Policymakers signalled cautious optimism for the remainder of 2026 while pledging to remain vigilant against external risks.</p><p>Economists expect rates to stay on hold through the third quarter.</p>', 'assets/hero-ekonomi.png', 2, 11, 0, 0, 0, 1, 0, NULL, 3800, '2026-06-28 18:00:00', '2026-06-28 18:30:00', '2026-06-28 18:30:00'),
(12, 'Homegrown Film Wins Top Prize at a Major International Festival', 'homegrown-film-wins-international-prize', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; A locally produced feature film has won the top prize at a prestigious international festival, marking a breakthrough for the national film industry.</p><p>Critics praised the film for its storytelling and cinematography, describing it as a landmark for regional cinema.</p><p>The director dedicated the award to a new generation of local filmmakers.</p>', 'assets/hero-hiburan.png', 5, NULL, 0, 0, 1, 1, 0, NULL, 6100, '2026-06-28 16:00:00', '2026-06-28 16:30:00', '2026-06-28 16:30:00'),
(13, 'Music Awards 2026: Full List of Winners and Standout Performances', 'music-awards-2026-winners', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; The 2026 Music Awards celebrated a landmark year for the local music scene, with fresh talent sharing the stage alongside established stars.</p><p>Organisers reported record viewership for the live broadcast, underscoring the growing global reach of the country music industry.</p><p>See the full list of winners and the most talked-about performances of the night.</p>', 'assets/hero-hiburan.png', 5, 11, 0, 0, 0, 0, 1, '04:12', 4300, '2026-06-28 14:00:00', '2026-06-28 14:30:00', '2026-06-28 14:30:00'),
(14, 'League Champions Crowned in a Dramatic Final-Day Finish', 'league-champions-crowned-final-day', '<p><strong>SURABAYA, PerdanaMentri.com</strong> &ndash; The national football league reached a thrilling conclusion, with the title decided on the final day of the season.</p><p>A late winner sealed the championship in front of a packed stadium, capping a season full of surprises.</p><p>Watch the highlights and key moments from the decisive matchday.</p>', 'assets/hero-olahraga.png', 4, 15, 0, 0, 0, 0, 1, '02:45', 3900, '2026-06-28 12:00:00', '2026-06-28 12:30:00', '2026-06-28 12:30:00'),
(15, 'Watch: Inside the New National AI Center', 'watch-inside-national-ai-center', '<p><strong>NUSANTARA, PerdanaMentri.com</strong> &ndash; Take an exclusive look inside the newly launched national artificial intelligence centre, from its research labs to its high-performance computing facilities.</p><p>Engineers explain how the centre plans to build local-language AI models and support key sectors such as agriculture and healthcare.</p><p>Watch the full behind-the-scenes tour.</p>', 'assets/hero-teknologi.png', 3, 23, 0, 0, 0, 0, 1, '05:30', 5200, '2026-06-28 10:00:00', '2026-06-28 10:30:00', '2026-06-28 10:30:00'),
(16, 'Five Wellness Trends Shaping Daily Routines in 2026', 'five-wellness-trends-2026', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; From mindful mornings to digital detox weekends, a new wave of wellness habits is reshaping how people structure their daily lives in 2026.</p><p>Experts highlight the growing popularity of balanced routines that blend physical activity, better sleep, and time away from screens.</p><p>Here are five trends worth watching this year.</p>', 'assets/hero-hiburan.png', 9, NULL, 0, 0, 0, 0, 0, NULL, 2400, '2026-06-28 08:00:00', '2026-06-28 08:30:00', '2026-06-28 08:30:00'),
(17, 'Ministry Unveils a Nationwide Digital Learning Initiative', 'ministry-unveils-digital-learning-initiative', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; The Ministry of Education has launched a nationwide digital learning initiative aimed at expanding access to quality education in remote areas.</p><p>The programme will provide connected classrooms, teacher training, and a shared library of online learning materials.</p><p>Officials say the initiative is a cornerstone of the country long-term human capital strategy.</p>', 'assets/hero-politik.png', 8, NULL, 0, 0, 0, 0, 0, NULL, 2600, '2026-06-27 20:00:00', '2026-06-27 20:30:00', '2026-06-27 20:30:00'),
(18, 'Startups Raise Record Funding as Digital Payments Surge', 'startups-raise-record-funding-digital-payments', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; Local technology startups raised record funding in the first half of 2026, led by a surge in digital payment and financial services platforms.</p><p>Investors point to a maturing ecosystem and a large, young population as key drivers of growth.</p><p>Founders say the momentum could position the country as a regional startup powerhouse.</p>', 'assets/hero-ekonomi.png', 2, 11, 0, 0, 0, 0, 0, NULL, 3100, '2026-06-27 18:00:00', '2026-06-27 18:30:00', '2026-06-27 18:30:00'),
(19, 'Streaming Platforms Report Record Local Viewership in 2026', 'streaming-platforms-record-local-viewership', '<p><strong>JAKARTA, PerdanaMentri.com</strong> &ndash; Streaming platforms have reported record viewership for locally produced series and films in 2026, reflecting rising demand for homegrown content.</p><p>Industry data shows local titles increasingly outperforming imported programming in prime time.</p><p>Producers say the trend is fueling new investment in domestic studios and talent.</p>', 'assets/hero-hiburan.png', 5, NULL, 0, 0, 0, 0, 0, NULL, 2800, '2026-06-27 16:00:00', '2026-06-27 16:30:00', '2026-06-27 16:30:00');


--
-- Indexes for dumped tables
--

ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `province_id` (`province_id`);

ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

ALTER TABLE `provinces`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

ALTER TABLE `provinces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

ALTER TABLE `articles`
  ADD CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_articles_province` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE SET NULL;
COMMIT;
