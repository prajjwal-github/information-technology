# Department of Information Technology – PCCOE Pune (Developer Handover)

Website for the **Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune**, structured as **server-rendered PHP include pages (`includes/` + `partials/`) following the PCCOE Elements Library & Coding Standards**, with **year-wise local media folders** for **Apache + PHP** hosting (`FileZilla` upload target). Built with **HTML5, PHP includes, CSS3, Bootstrap 5.3.3, Vanilla JavaScript, and Font Awesome** (no frameworks, no build step).

> **Note on Handover PDF:** `_dev/DOCS/IT_Department_Website_Handover.pdf` reflects an earlier revision and is **out of date** (intentionally not regenerated). See `_dev/DOCS/ELEMENTS_MIGRATION.md`, `_dev/AIML_PARITY_AUDIT.md`, and `_dev/ORIGINAL_PARITY_AUDIT.md` for full page mapping tables.

---

## 1. Architecture & Layered Stylesheets

- **Server-Side PHP Shell (`includes/` & `partials/`):**
  - `includes/bootstrap.php` — HTML escaping (`e()`), active filename helper (`current_page()`), session bootstrap (`ensure_session()`), and CSRF token generation/verification (`csrf_token()`, `verify_csrf_token()`). Required at the top of every root PHP page.
  - `includes/config.php` — Central site constants (`SITE_BASE_URL`, `SITE_URL`, `ASSET_VERSION`, `DEPT_EMAIL`, `DEFAULT_OG_IMAGE`, `DEFAULT_FAVICON`, institute/department contact details), `$SOCIAL_LINKS`, `$NAV_MENU` dropdown definition, `$HOME_PORTAL_LINKS`, and active-route helpers (`pccoe_current_page()`, `pccoe_resolved_active_page()`, `pccoe_link_is_active()`).
  - `includes/.htaccess` & `partials/.htaccess` — Deny direct Apache HTTP requests (`Require all denied`) to internal PHP include/partial files.
  - `partials/head.php` — Document `<head>`, canonical URL, Open Graph tags, meta `description`, conditional meta `keywords`, optional `robots`, favicon, fonts, icons, local Bootstrap 5.3.3, layered CSS, and `<noscript>` fallback styles.
  - `partials/header.php` — Elements `#01` Top Utility Strip, `#02` Brand Header (`+1px` department pill / `-1px` college name), and `#03` Sticky Department Navigation Bar (bold `700` single-row menu on desktop + mobile drawer, matching `pccoe-aiml` shell and original `https://it.pccoepune.com` 10-item menu tree).
  - `partials/spotlight.php` — Element `#05` Spotlight Breaking Updates Ticker rendered on every page (with `.ticker-control` pause/resume button).
  - `partials/page-banner.php` — Element `#06` Page Header Banner and compact Breadcrumbs (`0.75rem`, `gap: 6px`).
  - `partials/sidebar.php` — Element `#07` Dynamic Portal Navigation Sidebar (`#department-links`, mobile `.department-toggle`) + `.department-resources` wrapping Element `#20` 16:9 YouTube Virtual Tour Card (plus optional home Notices / News & Announcements feed).
  - `partials/footer.php` — Element `#17` Quick-Access Social Bar, 4-Column Master Footer (`GET IN TOUCH` + 5 social links, 170px Campus Map), `Useful Links` bar, shared `#lightboxModal` (`#16`/`#34`), Back-to-Top button, Bootstrap bundle, and `assets/js/main.js`.
- **Mandatory Stylesheet Load Order (`partials/head.php`):**
  1. `assets/vendor/bootstrap/css/bootstrap.min.css` (local Bootstrap 5.3.3)
  2. `assets/css/main.css` (byte-identical copy of `pccoe-aiml/assets/css/main.css` & `_dev/elements/css/main.css`)
  3. `assets/css/elements.css` (byte-identical copy of `pccoe-aiml/assets/css/elements.css` & `_dev/elements/css/elements.css`)
  4. `assets/css/it-style.css` (scoped IT-only overrides and page/component styles)
- **Interactive JavaScript (`assets/js/main.js`):** Vanilla JS only — sticky nav, hero slider & touch swipe (`#04`), testimonial carousel & `"Read more"` toggle (`#15`), animated KPI counters (`#14`), AIML-parity mobile drawer (`< 1200px`, `#03`) with `inert` background trap + `.submenu-button` toggles + strip relocation, sidebar accordion & `.department-toggle` (`#07`), bootstrap accordion Expand/Collapse toolbars (`#09`), spotlight `.ticker-control`, shared gallery lightbox (`#16`/`#28`/`#34`), accessibility font-scale & contrast controls, notice auto-scroll, welcome FDP modal, SVG image fallbacks, and `window.PCCOE_UI` directory helpers.
- **Dev-Only Reference Files (Isolated in `_dev/` & Protected by `_dev/.htaccess`):**
  - `_dev/.htaccess` (`Require all denied`)
  - `_dev/AIML_PARITY_AUDIT.md`, `_dev/ORIGINAL_PARITY_AUDIT.md`, `_dev/CODING_STANDARDS.md`, `_dev/build.py`, `_dev/README.md`
  - `_dev/elements/` (`HOW_TO_USE.md`, `CODE_REGULATIONS.md`, `common/`, `css/`, `aiml-new/`, `entc-new/`, `mca-new/`)
  - `_dev/DOCS/` (`README.md`, `ELEMENTS_MIGRATION.md`, `IT_Department_Website_Handover.pdf`)

---

## 2. Folder Structure

```text
information-technology/
├── index.php                           # Home page (hero slider, notices, overview, glance, links, testimonials, honours, Swaratarang 2k24)
├── 404.php                             # Custom styled HTTP 404 page (noindex)
├── *.php                               # 45 inner pages (42 linked sitemap pages + 4 unlinked ambiguous core-team pages + 404.php = 47 root PHP files)
├── includes/
│   ├── .htaccess                       # Deny direct web access (Require all denied)
│   ├── bootstrap.php                   # e(), current_page(), sessions & CSRF helpers
│   └── config.php                      # Central navigation array, site constants, and route helpers
├── partials/
│   ├── .htaccess                       # Deny direct web access (Require all denied)
│   ├── head.php                        # Canonical, OG, SEO meta, layered CSS & <noscript> fallback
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
│   ├── videos/
│   │   ├── rd_vid.mp4                  # PENDING manual FileZilla upload (130 MB, gitignored)
│   │   └── undated/                    # Local student feedback MP4 clips
│   └── vendor/bootstrap/               # Local Bootstrap 5.3.3 CSS & JS bundle
├── _dev/                               # Dev-only tools, docs & standards (Require all denied; filter out in FileZilla)
│   ├── .htaccess                       # Deny direct web access (Require all denied)
│   ├── AIML_PARITY_AUDIT.md            # AIML parity audit & 53-page checklist
│   ├── CODING_STANDARDS.md             # PCCOE coding standards
│   ├── DOCS/                           # Handover docs & migration tracker
│   ├── elements/                       # PCCOE elements catalog & templates
│   ├── README.md                       # Repository README
│   └── build.py                        # Automated QA verification script
├── robots.txt                          # Search crawler rules & sitemap location
├── sitemap.xml                         # XML sitemap covering all 42 linked original public pages
├── .htaccess                           # Live Apache PHP + security headers + ErrorDocument 404 + 301s
└── _redirects                          # Courtesy redirect mirror (Netlify does not run PHP)
```

### Final Page List (42 Linked Pages + 4 Unlinked Ambiguous + `404.php`)

- **Top-Level Navigation (37 internal pages + 1 external):**
  - `index.php` (HOME)
  - **About us:** `about.php`, `vision-mission.php`, `hod.php`, `pso.php`, `bos.php`
  - **People:** `faculty-profile.php`, `admin-staff-profile.php`
  - **Academics:** `b-tech-it.php`, `m-tech-it.php`, `btechsyllabus.php`, *(Examination -> external `pccoepune.com`)*, `timetables.php`, `acalender.php`
  - **Research:** `research-coordinator-desk.php`, `patents-and-copyrights.php`, `publication.php`, `research-grants-publications.php`, `books-published.php`, `workshops-conferences.php`, `entrepreneurship-activities.php`, `consultancy-work.php`, `center-of-excellence.php`
  - **Student Corner:** `professional-chapters.php`, `student-dev-welfare.php`, `stud-achievements.php`, `pdc.php`
  - **Placements:** `placements.php`, `internships.php`, `alumini.php`, `training.php`, `mou.php`
  - **Facilities:** `infrastructure.php`, `research_facilities.php`, `library.php`, `tutorial-room.php` *(banner + heading only; original site has no content/images yet)*
  - `activities.php` (Activities)
  - `contact.php` (Contact)
- **Linked Original Subpages (5):** `dcoe.php`, `iot.php`, `itsa-event.php`, `higher-study-cell-events.php`, `notices.php`
- **Unlinked Ambiguous Subpages Kept for Department Decision (4):** `codechef-core-team.php`, `gdgc-core-team.php`, `ieee-core-team.php`, `mlsc-core-team.php` *(existed on original site only under removed `itsa`)*
- **Removed Non-Original Pages (8, retargeted via `301` in `.htaccess`):** `archives_syllabi.php` (+ 15 exclusive PDFs), `research-area-sigs.php`, `stud_satisfaction.php`, `itsa.php`, `nss-and-isr.php`, `higher-studies.php`, `stud-activities.php`, `workshops.php`

**Original Parity Updates (`original-parity` branch):**
- Navigation, sidebar, home portal links, and `sitemap.xml` trimmed to exact original `https://it.pccoepune.com` structure.
- Removed `.content-card-badge`, `.block-badge`, `.glance-badge-tag`, `Showing X of Y` count pills, `#staffCountLabel`, and faculty summary stat tiles / pill counts.
- Updated Research Coordinator Desk to **Dr. Sandhya Sandeep Waghere** (`sandhya.shinde@pccoepune.org`) and set Dr. R. Venkateswaran's designation to `Adjunct Faculty`.
- Replaced `"Email"` buttons / envelope-only links with full clickable `mailto:` addresses (`text-break`).
- Removed extra home KPI counter block and sidebar Helpdesk card; reordered `index.php` sections to match original sequence.

---

## 3. Coding Rules & Asset Guidelines

- **Markup & Components:** Use Bootstrap 5.3.3 utilities and standard PCCOE components (`.content-card`, `.pccoe-accordion` with only the first `.accordion-collapse.show`, `.table-responsive.pccoe-table-wrap > table.table.table-bordered.align-middle.pccoe-table`, `.pdf-card`, `.aiml-gallery-card` lightbox triggers, `.pccoe-outcome-card`, `.metric-card`, `.pccoe-contact-list`, `.ratio` around `<video>`/`<iframe>`).
- **Zero Inline CSS / Style Tags:** Do not add `style="..."` attributes or `<style>` blocks inside pages. Place reusable IT rules in `assets/css/it-style.css`.
- **Year-Wise Media:** Dated event images go into `assets/images/<year>/<section>/`, permanent assets into `assets/images/common/<section>/`, and local videos into `assets/videos/<year>/` with lowercase-hyphen filenames and accurate `alt` text. Keep `.htaccess` single-hop `301` redirects intact if moving published files.

---

## 4. How to Run Locally & Verify (`build.py`)

Serve via PHP's built-in development server (required for `includes/` and `partials/`):

```bash
php -S localhost:8000
```

Visit `http://localhost:8000/index.php`.

Run the automated QA suite (PHP lint, sitemap, `.htaccess`, local media, `php -S` HTTP 200/404, canonical/OG/keywords, contact CSRF + validation):

```bash
python _dev/build.py
```

---

## 5. How to Add a New Page

1. Create a lowercase root `.php` file (e.g., `new-page.php`).
2. Start with `require_once __DIR__ . '/includes/bootstrap.php';`, set `$pageTitle`, `$pageDescription`, `$pageKeywords`, `$bannerTitle`, `$breadcrumbs`, and `$sidebarSection` (plus optional `$activePage` if it is a sub-page not listed in `$NAV_MENU`), then `include` `partials/head.php`, `header.php`, `spotlight.php`, and `page-banner.php`.
3. Wrap the sidebar (`partials/sidebar.php`) and `<main class="col-lg-9 col-md-8 main-content-stream" id="main-content">` inside `<div class="container py-4"><div class="row g-4">...</div></div>`, then `include __DIR__ . '/partials/footer.php';` (optional `$extraFooterScripts` before footer).
4. Add the route to `$NAV_MENU` in `includes/config.php` (so navigation and sidebar populate automatically), add it to `sitemap.xml`, and add a `301` redirect in `.htaccess` if replacing an older `.html` path.

---

## 6. Deployment & Rollback

- **FileZilla Direct Upload Filter (`E:\information-technology-main` -> Server):** In FileZilla (`View -> Filename filters...`), exclude **`_dev`**, **`.git`**, **`.gitignore`**, and **`_redirects`** (both directories and files as applicable) so development files and Git metadata are never uploaded, while **including `.htaccess`, `includes/.htaccess`, and `partials/.htaccess`**.
- **Manual FileZilla Upload for Large Video (`rd_vid.mp4`):** `research_facilities.php` uses `<video controls>` pointing to `assets/videos/rd_vid.mp4`. Because the video is `~130 MB` (above GitHub's `100 MB` file limit), `assets/videos/rd_vid.mp4` is listed in `.gitignore` and **must be uploaded separately via FileZilla** into `assets/videos/rd_vid.mp4` on the Apache server (currently marked **pending**).
- **Server Requirements:** PHP 8.x, Apache with `mod_rewrite` + `mod_headers` + `mod_authz_core` enabled, and `AllowOverride All`.
- **Rollback Checkpoints:**
  - `before-original-parity` (`3a34a08`) — pre-original-parity state on `main`.
  - Earlier tags: `before-aiml-parity`, `before-elements-standards`, `before-php-year-wise`, `before-asset-update`, `before-mayur-design`, `before-animation-update`.

---

## 7. Known Remaining Items & Follow-Ups

- **Pending Video Upload (`assets/videos/rd_vid.mp4`):** `research_facilities.php` now uses a local `<video controls>` player inside `.ratio.ratio-16x9` pointing to `assets/videos/rd_vid.mp4`, which is excluded from Git via `.gitignore` (`~130 MB` exceeds GitHub's `100 MB` limit) and must be uploaded manually via FileZilla.
- **Missing Flyer (`kalpataru-poster.pdf`):** `m-tech-it.php` links to `assets/pdf/kalpataru-poster.pdf` (missing from official source and PC archive).
- **Files Over `10 MB`:** `assets/pdf/bos-mom-5.pdf` (`10.8 MB`) and `assets/pdf/pcet-brochure-2026.pdf` (`15.02 MB`); `0` files exceed `50 MB`.
- **Contact Form Mail Delivery:** `contact.php` implements CSRF protection, field validation, and `mail()` delivery with a fallback notice displaying `Pccoeitdept@gmail.com` if server `mail()` is unavailable.
- **Deferred Scope / Follow-Ups:** WebP conversion of the `287` non-WebP images under `assets/images/`, and department decision on local Bootstrap 5.3.3 vs CDN.
