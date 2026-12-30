# Department of Information Technology – PCCOE Pune (Developer Handover)

Website for the **Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune**, structured as **server-rendered PHP include pages (`includes/` + `partials/`) following the PCCOE Elements Library & Coding Standards**, with **year-wise local media folders** for **Apache + PHP** hosting (`FileZilla` upload target). Built with **HTML5, PHP includes, CSS3, Bootstrap 5.3.3, Vanilla JavaScript, and Font Awesome** (no frameworks, no build step).

> **Note on Handover PDF:** `DOCS/IT_Department_Website_Handover.pdf` reflects an earlier revision and is **out of date** (intentionally not regenerated in the `elements-standards` migration). See `DOCS/ELEMENTS_MIGRATION.md` for the full 53-page elements mapping table.

---

## 1. Architecture & Layered Stylesheets

- **Server-Side PHP Shell (`includes/` & `partials/`):**
  - `includes/config.php` — Central site constants (`SITE_URL`, `ASSET_VERSION`, institute/department contact details), `$SOCIAL_LINKS`, `$NAV_MENU` dropdown definition, `$HOME_PORTAL_LINKS`, and active-route helpers (`pccoe_current_page()`, `pccoe_resolved_active_page()`, `pccoe_link_is_active()`).
  - `partials/head.php` — Document `<head>`, fonts, icons, local Bootstrap 5.3.3, layered CSS, and `<noscript>` fallback styles.
  - `partials/header.php` — Elements `#01` Top Utility Strip, `#02` Brand Header (`+1px` department pill / `-1px` college name), and `#03` Sticky Department Navigation Bar (bold `700` single-row menu on desktop + mobile drawer).
  - `partials/spotlight.php` — Element `#05` Spotlight Breaking Updates Ticker rendered on every page.
  - `partials/page-banner.php` — Element `#06` Page Header Banner and compact Breadcrumbs (`0.75rem`, `gap: 6px`).
  - `partials/sidebar.php` — Element `#07` Dynamic Portal Navigation Sidebar + Element `#20` 16:9 YouTube Virtual Tour Card (plus optional home Notices/Helpdesk extras).
  - `partials/footer.php` — Element `#17` Quick-Access Social Bar, 4-Column Master Footer (16:9 Campus Map), shared `#lightboxModal` (`#16`/`#34`), Back-to-Top button, Bootstrap bundle, and `assets/js/main.js`.
- **Mandatory Stylesheet Load Order (`partials/head.php`):**
  1. `assets/vendor/bootstrap/css/bootstrap.min.css` (local Bootstrap 5.3.3)
  2. `assets/css/main.css` (byte-identical copy of `elements/css/main.css`)
  3. `assets/css/elements.css` (byte-identical copy of `elements/css/elements.css`)
  4. `assets/css/it-style.css` (scoped IT-only overrides and page/component styles)
- **Interactive JavaScript (`assets/js/main.js`):** Vanilla JS only — sticky nav, hero slider & touch swipe (`#04`), testimonial carousel & `"Read more"` toggle (`#15`), animated KPI counters (`#14`), mobile drawer (`< 1200px`, `#03`), sidebar accordion (`#07`), bootstrap accordion Expand/Collapse toolbars (`#09`), shared gallery lightbox (`#16`/`#28`/`#34`), accessibility font-scale & contrast controls, notice auto-scroll, welcome FDP modal, and `window.PCCOE_UI` directory helpers.
- **Dev-Only Reference Files (Excluded from Production Upload):**
  - `CODING_STANDARDS.md`
  - `elements/` (`HOW_TO_USE.md`, `CODE_REGULATIONS.md`, `common/`, `css/`, `aiml-new/`, `entc-new/`, `mca-new/`)
  - `DOCS/` (`README.md`, `ELEMENTS_MIGRATION.md`, `IT_Department_Website_Handover.pdf`)

---

## 2. Folder Structure

```text
information-technology/
├── index.php                           # Home page (9-slide hero, KPI counters, overview, testimonials, events)
├── *.php                               # 52 inner pages (53 root .php pages total)
├── includes/
│   └── config.php                      # Central navigation array, site constants, and route helpers
├── partials/
│   ├── head.php                        # Layered CSS & font/icon loader + <noscript> accordion fallback
│   ├── header.php                      # #01 top strip, #02 brand header, #03 sticky navbar & drawer
│   ├── spotlight.php                   # #05 shared Spotlight ticker bar
│   ├── page-banner.php                 # #06 page header banner & compact breadcrumbs
│   ├── sidebar.php                     # #07 portal accordion sidebar, #20 video card & home extras
│   └── footer.php                      # #17 sticky social bar, 4-col footer, #lightboxModal, JS scripts
├── data/
│   └── faculty-data.js                 # Structured array (IT_FACULTY_DATA) of 25 faculty profiles
├── assets/
│   ├── css/
│   │   ├── main.css                    # Standard shell CSS (unmodified from elements/css/main.css)
│   │   ├── elements.css                # Standard elements CSS (unmodified from elements/css/elements.css)
│   │   └── it-style.css                # IT-scoped overrides (header sizes, 1-row bold nav, card headers, etc.)
│   ├── js/
│   │   └── main.js                     # Unified portal interactivity & accessibility scripts
│   ├── images/
│   │   ├── <year>/<section>/           # Dated media (2021..2026 or academic year e.g. 2024-25, 2025-26)
│   │   ├── common/<section>/           # Permanent photos (logos, faculty/HoD portraits, labs, club logos)
│   │   ├── undated/<section>/          # Event-type images where no year can be verified
│   │   └── README.md                   # Image & video year-wise folder guide
│   ├── pdf/                            # Local department PDFs (never moved/renamed)
│   ├── videos/undated/                 # Local student feedback MP4 clips
│   └── vendor/bootstrap/               # Local Bootstrap 5.3.3 CSS & JS bundle
├── elements/                           # Dev-only PCCOE elements catalog & templates (do not upload)
├── CODING_STANDARDS.md                 # Dev-only coding standards (do not upload)
├── DOCS/                               # Documentation & migration tracker (do not upload)
├── .htaccess                           # Live Apache PHP + mod_rewrite 301 & extensionless config
└── _redirects                          # Courtesy redirect mirror (Netlify does not run PHP)
```

---

## 3. Coding Rules & Asset Guidelines

- **Markup & Components:** Use Bootstrap 5.3.3 utilities and standard PCCOE components (`.content-card`, `.pccoe-accordion` with only the first `.accordion-collapse.show`, `.table-responsive.pccoe-table-wrap > table.table.table-bordered.align-middle.pccoe-table`, `.pdf-card`, `.aiml-gallery-card` lightbox triggers, `.pccoe-outcome-card`, `.metric-card`, `.pccoe-contact-list`, `.ratio` around `<video>`/`<iframe>`).
- **Zero Inline CSS / Style Tags:** Do not add `style="..."` attributes or `<style>` blocks inside pages. Place reusable IT rules in `assets/css/it-style.css`.
- **Year-Wise Media:** Dated event images go into `assets/images/<year>/<section>/`, permanent assets into `assets/images/common/<section>/`, and local videos into `assets/videos/<year>/` with lowercase-hyphen filenames and accurate `alt` text. Keep `.htaccess` single-hop `301` redirects intact if moving published files.

---

## 4. How to Run Locally (PHP CLI)

Serve via PHP's built-in development server (required for `includes/` and `partials/`):

```bash
php -S localhost:8000
```

Visit `http://localhost:8000/index.php`.

---

## 5. How to Add a New Page

1. Create a lowercase root `.php` file (e.g., `new-page.php`).
2. At the top, set `$pageTitle`, `$pageDescription`, `$bannerTitle`, `$breadcrumbs`, `$sidebarSection` (and optional `$activePage` if it is a sub-page not listed in `$NAV_MENU`), then `include` `partials/head.php`, `header.php`, `spotlight.php`, and `page-banner.php`.
3. Wrap the sidebar (`partials/sidebar.php`) and `<main class="col-lg-9 col-md-8 main-content-stream" id="main-content">` inside `<div class="container py-4"><div class="row g-4">...</div></div>`, then `include __DIR__ . '/partials/footer.php';` (optional `$extraFooterScripts` before footer).
4. Add the route to `$NAV_MENU` in `includes/config.php` (so navigation and sidebar populate automatically), and add a `301` redirect in `.htaccess` if replacing an older `.html` path.

---

## 6. Deployment & Rollback

- **Production Upload (`it-php-upload`):** Upload site root **excluding** `.git/`, `DOCS/`, `_redirects`, `elements/`, and `CODING_STANDARDS.md`, while **including `.htaccess`**.
- **Server Requirements:** PHP 8.x, Apache with `mod_rewrite` enabled, and `AllowOverride All`.
- **Rollback Checkpoints:**
  - `before-elements-standards` (`73ba0ff`) — pre-elements PHP + year-wise state.
  - Earlier tags: `before-php-year-wise`, `before-asset-update`, `before-mayur-design`, `before-animation-update`.

---

## 7. Known Remaining Items & Follow-Ups

- **External Research Video (`rd_vid.mp4`):** `research_facilities.php` retains `https://it.pccoepune.com/assets/videos/rd_vid.mp4` (`130.24 MB`, above GitHub's `100 MB` limit) inside `.ratio.ratio-16x9` until re-hosted on YouTube.
- **Missing Flyer (`kalpataru-poster.pdf`):** `m-tech-it.php` links to `assets/pdf/kalpataru-poster.pdf` (missing from official source and PC archive).
- **Files Over `10 MB`:** `assets/pdf/bos-mom-5.pdf` (`10.8 MB`) and `assets/pdf/pcet-brochure-2026.pdf` (`15.02 MB`); `0` files exceed `50 MB`.
- **Deferred Scope / Follow-Ups:** Contact-form server handler (`contact.php` remains mailto-assisted static JS), custom `404` error page, SEO `sitemap.xml` / `robots.txt` / Open Graph tags, WebP conversion of the `287` non-WebP images under `assets/images/`, and department decision on local Bootstrap 5.3.3 vs CDN.
