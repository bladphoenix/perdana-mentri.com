# Perdana Mentri — Trusted Breaking News Portal (English Edition)

**perdana-mentri.com** is a modern, interactive, responsive news portal with a full admin
panel (CRUD). It is built with plain PHP (PDO/MySQL), vanilla CSS, and vanilla JavaScript —
the same proven stack as perdanamentri.com, localized to English.

## ✨ Features

- **Modern & Responsive** — adapts to desktop, tablet, and mobile.
- **Dark / Light Mode** — theme toggle saved to the browser.
- **Breaking News Ticker** — animated marquee of the latest breaking stories.
- **Dynamic Categories** — Politics, Economy, Technology, Sports, Entertainment, World, Health, Education, Lifestyle.
- **Interactive Search Overlay** — open with the search button or `Ctrl` / `⌘` + `K`.
- **Mobile Hamburger Menu** — dedicated sidebar navigation for phones.
- **Magazine-style Hero** — featured story plus side highlights.
- **Sidebar Widgets** — trending stories and editor picks.
- **Video Section** — dedicated area for multimedia stories.
- **Per-article Pages** — every story has its own SEO-friendly URL: `article.php?slug=...`.
- **Admin Panel (CRUD)** — create, edit, and delete articles and categories, with image upload.

## 🛠️ Tech Stack

- **PHP 8** (PDO, prepared statements)
- **MySQL / MariaDB** (utf8mb4)
- **HTML5 + CSS3** (Flexbox, Grid, CSS variables, custom animations)
- **Vanilla JavaScript** (theme, live clock, search, mobile menu, scroll reveal)

## 📂 Directory Structure

```text
perdana-mentri.com/
│
├── index.php               # Homepage
├── article.php             # Single article page (?slug=...)
├── category.php            # Category listing page (?slug=...)
├── province.php            # Regions index + per-province news (?slug=...)
├── style.css               # Styling (theme variables, layout, responsiveness)
├── script.js               # Interactive logic
├── database.sql            # Full schema + bilingual sample content + 38 provinces
├── .htaccess               # cPanel PHP directives
├── inc/
│   └── i18n.php            # ID/EN dictionary + translation helpers
├── assets/                 # Hero images
│   └── uploads/            # Uploaded article images (writable)
└── admin/
    ├── index.php           # Dashboard
    ├── login.php           # Login
    ├── logout.php
    ├── articles.php        # Article CRUD list
    ├── article_form.php    # Add / edit article (category + province + flags)
    ├── article_delete.php
    ├── categories.php      # Category CRUD list
    ├── category_form.php   # Add / edit category (EN + ID name)
    ├── category_delete.php
    ├── provinces.php       # Province CRUD list
    ├── province_form.php   # Add / edit province
    ├── province_delete.php
    ├── social.php          # Social media links CRUD list
    ├── social_form.php     # Add / edit social link
    ├── social_delete.php
    ├── config/db.php       # Database connection settings
    └── includes/           # Shared header, footer, auth guard
```

## 🚀 Deployment (cPanel)

1. **Create the database** in cPanel (MySQL Databases) — e.g. `rsudiska_perdanamentri_en` —
   and a database user with full privileges on it.
2. **Import `database.sql`** via phpMyAdmin. It creates the `categories`, `users`, and
   `articles` tables and loads English sample content.
3. **Edit `admin/config/db.php`** so `$db`, `$user`, and `$pass` match the database and user
   you created in step 1.
4. **Upload** all files to the `perdana-mentri.com` document root.
5. Make sure **`assets/uploads/`** is writable (permission `755`) so article image uploads work.

## 🔑 Admin Login

- URL: `https://perdana-mentri.com/admin/login.php`
- Username: `admin`
- Password: **the same password you already use for the perdanamentri.com admin panel**
  (the stored bcrypt hash is identical). To change it, replace the hash in the `users` table
  with a new `password_hash($newPassword, PASSWORD_BCRYPT)` value.

## 📝 Categories & Slugs

| Category      | Slug          |
| ------------- | ------------- |
| Politics      | politics      |
| Economy       | economy       |
| Technology    | technology    |
| Sports        | sports        |
| Entertainment | entertainment |
| World         | world         |
| Health        | health        |
| Education     | education     |
| Lifestyle     | lifestyle     |

## 🌐 Bilingual (ID / EN)

The public site has an **ID / EN language switch** in the navbar. It is a *UI toggle*:
the interface (menus, buttons, section titles, sidebar, footer, dates, and relative
time) switches between Indonesian and English, while each article's title and body stay
as written. The choice is saved to a `pm_lang` cookie for 30 days; English is the default.

- All translations live in one file: [inc/i18n.php](inc/i18n.php) — a `key => {en, id}`
  dictionary plus helpers (`t()`, `pm_lang()`, `pm_name()`, `pm_pick()`, `pm_time_ago()`,
  `pm_date_short()`, `pm_dateline()`, `pm_lang_url()`).
- Category **names** are bilingual too: `categories.name` (English) + `categories.name_id`
  (Indonesian). Add/translate them in the admin category form.

## 🗺️ Regions (38 Provinces)

Every article can be assigned to one of Indonesia's **38 provinces** (or left as
*National*). Readers browse regional news via the **Regions** dropdown in the navbar.

- [province.php](province.php) — with no `?slug=`, shows the "Browse by Region" index of
  all 38 provinces; with `?slug=...`, shows that province's news feed (paginated).
- `provinces` table: `name` (English), `name_id` (Indonesian), `slug`. Managed in the
  admin under **Provinces** (`admin/provinces.php`).
- `articles.province_id` — nullable foreign key (`ON DELETE SET NULL`); pick the province
  in the admin article form.

> ⚠️ **Re-import required:** the schema changed (added `categories.name_id`, the
> `provinces` table, and `articles.province_id`). Re-import `database.sql` — it drops and
> recreates the tables, so back up any live content first.

## 🔗 Social Media Links

The footer's social icons are **managed from the admin panel** — no code editing needed
when a URL changes. Go to **Admin » Social Media** (`admin/social.php`) to edit each link's
URL, pick its icon, reorder it, or toggle it on/off. Add new platforms with **Add Social Link**.

- Stored in the `social_links` table (`platform`, `icon`, `url`, `sort_order`, `is_active`).
- Available icons: Facebook, X (Twitter), Instagram, YouTube, TikTok, LinkedIn, WhatsApp,
  Telegram, and a generic link icon.
- Every public page renders only the **active** links, ordered by `sort_order`. Links whose
  URL is still `#` render but point nowhere until you set a real URL.

> ⚙️ **If you already imported an earlier `database.sql`**, don't re-import (it would wipe
> your data). Instead run **`migration_social_links.sql`** once in phpMyAdmin — it creates the
> `social_links` table and seeds the five default platforms without touching anything else.

---
Built as the bilingual (ID/EN) edition of the Perdana Mentri news portal with 38-province regional coverage and admin-managed social links.
