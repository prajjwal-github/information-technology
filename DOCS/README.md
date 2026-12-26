# Department of Information Technology – PCCOE Pune (Developer Handover)

Website for the **Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune**, now structured as **`.php` pages with year-wise local media folders** for **Apache + PHP** hosting (`FileZilla` upload target), built using **HTML5, PHP-served static markup, CSS3, Bootstrap 5, Vanilla JavaScript, and Font Awesome** (no frameworks, no build step).

## 1. Design Source & Architecture

- **Unified Design System:** Adopted from the PCCOE departmental reference design (`MayurKharat0390/PCCOE-Computer-Dept`) so all PCCOE departments share one consistent visual identity, `:root` CSS tokens, layout structure, and reusable shell architecture.
- **Department-Agnostic Shared Assets:**
  - `assets/css/style.css` — `:root` design tokens (`--shadow-sidebar`, `--pccoe-navy-royal`, `--pccoe-gold-wash`), typography (`Outfit` + `Plus Jakarta Sans`), top strip, brand header pill (`+1px` `.dept-title-text`, `-1px` `.college-name`), cerulean sticky navigation (`font-weight: 700`), spotlight ticker bar, compact breadcrumbs (`0.75rem`, `gap: 6px`), hero slider, KPI counters, sidebars (`--shadow-sidebar: 0 1px 4px rgba(4, 40, 71, 0.12)`), footer, page banners, cards, tables, accordions, PDF cards, WCAG AA contrast fixes, and accessibility rules (`prefers-reduced-motion`, `body.contrast-high`, `A-/A/A+`).
  - `assets/js/site-components.js` — Reusable loader for `[data-pccoe-header]`, `[data-pccoe-spotlight]` (auto-inserted below header on every page), `[data-pccoe-footer]`, `[data-pccoe-video]`, and `[data-pccoe-sidebar]`. Handles `.php`, legacy `.html`, and extensionless Apache URLs (`/about` → `about.php`); child sub-pages pass `data-pccoe-active="<parent>.php"`.
  - `assets/js/main.js` — Sticky nav, mobile drawer & accordions, hero slider & touch swipe, testimonial carousel & `"Read more"` toggle, KPI counters, back-to-top, accessibility font scale & high-contrast persistence, notice board auto-scroll, welcome FDP popup, and reusable `window.PCCOE_UI` directory helpers.
- **Department Content Separation:** All IT copy, photos, faculty records (`data/faculty-data.js`), PDFs, contacts (`Pccoeitdept@gmail.com`, `pccoeadmin@gmail.com`, `+91 - 9960984347`, `020-27600061-2222`), and navigation items live strictly inside the root `.php` files, `partials/*.php`, and `data/`.

## 2. Folder Structure

```text
information-technology/
├── index.php                           # Home page (9-slide hero, KPI counters, notices, testimonials)
├── *.php                               # 52 inner pages (53 root .php pages total)
├── partials/
│   ├── site-header.php                 # Top utility strip, PCCOE IT brand header, sticky navigation bar
│   ├── spotlight.php                   # Shared Spotlight ticker (injected below header on all pages)
│   ├── site-footer.php                 # 4-column master footer, campus map, legal strip, back-to-top button
│   └── video-card.php                  # IT Department Virtual Tour card
├── data/
│   └── faculty-data.js                 # Structured array (IT_FACULTY_DATA) of 25 faculty & industry profiles
├── assets/
│   ├── css/style.css                   # Shared design system & component styles
│   ├── js/site-components.js           # Shared shell, spotlight & auto-sidebar loader
│   ├── js/main.js                      # Interactive behaviors & accessibility controls
│   ├── images/
│   │   ├── <year>/<section>/           # Dated media (2021..2026 or academic year e.g. 2024-25, 2025-26)
│   │   ├── common/<section>/           # Permanent photos (logos, faculty/HoD portraits, labs, club & company logos)
│   │   ├── undated/<section>/          # Event-type images where no year can be verified
│   │   └── README.md                   # Image & video year-wise folder guide
│   ├── pdf/                            # Local department PDFs (never moved/renamed)
│   ├── videos/undated/                 # Local student feedback MP4 clips
│   └── vendor/bootstrap/               # Local Bootstrap 5.3.3 CSS & JS bundle
├── DOCS/
│   ├── README.md                       # Developer guide
│   └── IT_Department_Website_Handover.pdf
├── .htaccess                           # Live Apache PHP + mod_rewrite 301 & extensionless config
└── _redirects                          # Courtesy redirect mirror (Netlify does not run PHP)
```

## 3. Asset Folder & Year-Wise Naming Rules

- **How Media Years Are Decided (Strict Priority Order):**
  1. Text directly beside the image on the page (date, event title, caption, alt text, card/accordion heading).
  2. Year present in the filename.
  3. Year in an associated data record.
  4. Year in the section's own heading.
  5. Image EXIF `DateTimeOriginal` metadata (only when steps 1–4 give nothing).
  6. Otherwise placed under `undated/<section>/` (never guessed from git or filesystem timestamps).
- **Calendar vs Academic Years:** Calendar years (`2026/`, `2025/`, `2024/`, etc.) are used by default whenever a calendar date is present. Academic-year folders (`2021-22/`, `2023-24/`, `2024-25/`, `2025-26/`, `2026-27/`) are used when the only evidence is an academic year (batch photos, A.Y. PTM galleries, placement stats).
- **Permanent Assets (`common/`):** Logos, favicons, apple touch icons, HoD & faculty portraits, admin/SDW staff, lab & classroom infrastructure photos, MoU collages, Centre of Excellence icons, club logos, recruiter logos, and permanent testimonials/alumni profiles live under `assets/images/common/<section>/`.
- **Naming Format:** Lowercase ASCII only, single hyphens (`-`), no spaces/underscores/uppercase, two-digit sequences (`-01`, `-02`), original extension preserved.

## 4. How to Add a New Image or Video

1. Name the file lowercase-hyphenated (e.g., `assets/images/2026/activities/ai-symposium-01.webp`). Keep files `< 10 MB` where possible (`< 100 MB` hard limit for GitHub).
2. Place dated event/achievement images in `assets/images/<year>/<section>/`, permanent assets in `assets/images/common/<section>/`, and local videos in `assets/videos/<year>/`.
3. Update the `.php` file or `data/faculty-data.js` with exact case-sensitive relative path, `loading="lazy"`, and accurate `alt` text taken from page words (`alt=""` if decorative).
4. If renaming or moving a previously published media file, add a **single-hop `301` redirect** from the old path to the final path in `.htaccess` (and mirror in `_redirects`). Never create multi-hop redirect chains.

## 5. How to Run Locally (PHP CLI)

Because `assets/js/site-components.js` loads `partials/*.php` asynchronously, **do not open `.php` files via `file://`**. Serve with PHP's built-in server:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/index.php` (tested on `PHP 8.3.38`).

## 6. How to Add a New Page

1. Copy any inner `.php` page (e.g., `about.php`) to a **lowercase** root filename (e.g., `new-page.php`).
2. Update `<title>`, `<meta name="description">`, `.breadcrumbs-nav`, `<h1 class="page-title">`, and `<p class="page-subtitle">`.
3. Set `data-pccoe-sidebar="<section>"` (`about`, `people`, `academics`, `research`, `student`, `placements`, `facilities`, or `activities`). If it is a sub-page not in the top dropdown, set `data-pccoe-active="<parent>.php"` on `[data-pccoe-header]`. Spotlight loads automatically.
4. Add `<page>.html -> <page>.php` `301` rule in `.htaccess` if replacing an older `.html` route, and add the link inside `partials/site-header.php`.

## 7. Server Requirements, Deployment & Rollback

- **Production Hosting (Apache + PHP):** Upload the web root (without `.git/`, `DOCS/`, or `_redirects`) via FileZilla to Apache.
  - Requires **PHP 8.x** (tested on `PHP 8.3.38`), **Apache `mod_rewrite` enabled**, and **`AllowOverride All`** so `.htaccess` (`AddDefaultCharset UTF-8`, `DirectoryIndex index.php index.html`, `53` `.html → .php` redirects, `568` flat 1-hop media redirects, and extensionless routes) executes properly.
- **Obsolete Server Cleanup:** Delete old `*.html` files and legacy root media folders (`assets/images/<section>/` outside `common/`, `undated/`, and year folders; and `assets/videos/feedback1.mp4`, `feedback2.mp4`) after deploying `.php` + `.htaccess`.
- **Rollback Checkpoints:** Git tag `before-php-year-wise` restores pre-PHP static `.html` state (`f7a3bad`). Earlier tags: `before-asset-update`, `before-mayur-design`, `before-animation-update`.

## 8. Remaining Items & Pending Confirmations

- **External Research Video (`rd_vid.mp4`):** `research_facilities.php` retains `https://it.pccoepune.com/assets/videos/rd_vid.mp4` (`130.24 MB`, over GitHub's `100 MB` limit) until re-hosted on YouTube.
- **Missing Flyer (`kalpataru-poster.pdf`):** `m-tech-it.php` links to `assets/pdf/kalpataru-poster.pdf` (HTTP `404` on official source, missing locally).
- **Files Over `10 MB`:** `assets/pdf/bos-mom-5.pdf` (`10.8 MB`) and `assets/pdf/pcet-brochure-2026.pdf` (`15.02 MB`); `0` files exceed `50 MB`.
- **Editorial Source Confirmations:** `Visiting / Industry` faculty pill (`Dr. R. Venkateswaran`), `Vadali` spelling standardization, and omitted NBA Documents/Portal links.
