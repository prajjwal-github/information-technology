# Department of Information Technology – PCCOE Pune (Developer Handover)

Static website for the **Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune**, built using **HTML5, CSS3, Bootstrap 5, Vanilla JavaScript, and Font Awesome** (no PHP, no frameworks, no build step).

## 1. Design Source & Architecture

- **Unified Design System:** Adopted from the PCCOE departmental reference design (`MayurKharat0390/PCCOE-Computer-Dept`) so all PCCOE departments share one consistent visual identity, `:root` CSS tokens, layout structure, and reusable shell architecture.
- **Department-Agnostic Shared Assets:**
  - `assets/css/style.css` — `:root` design tokens (`--shadow-sidebar`, `--pccoe-navy-royal`, `--pccoe-gold-wash`), typography (`Outfit` + `Plus Jakarta Sans`), top strip, brand header pill (`+1px` `.dept-title-text`, `-1px` `.college-name`), cerulean sticky navigation (`font-weight: 700`), spotlight ticker bar, compact breadcrumbs (`0.75rem`, `gap: 6px`), hero slider, KPI counters, sidebars (`--shadow-sidebar: 0 1px 4px rgba(4, 40, 71, 0.12)`), footer, page banners, cards, tables, accordions, PDF cards, WCAG AA contrast fixes, and accessibility rules (`prefers-reduced-motion`, high contrast `body.contrast-high`, `A-/A/A+`).
  - `assets/js/site-components.js` — Reusable loader for `[data-pccoe-header]`, `[data-pccoe-spotlight]` (auto-inserted directly below header on every page), `[data-pccoe-footer]`, `[data-pccoe-video]`, and `[data-pccoe-sidebar]`. Sidebars auto-generate from matching top-level dropdown menus in `partials/site-header.html`; child sub-pages pass `data-pccoe-active="<parent>.html"` on `[data-pccoe-header]`.
  - `assets/js/main.js` — Sticky nav, mobile drawer & accordions, hero slider & touch swipe, testimonial carousel & `"Read more"` toggle, KPI counters, back-to-top, accessibility font scale & high-contrast persistence, notice board auto-scroll, welcome FDP popup, and reusable `window.PCCOE_UI` directory helpers.
- **Department Content Separation:** All IT copy, photos, faculty records (`data/faculty-data.js`), PDFs, contacts (`Pccoeitdept@gmail.com`, `pccoeadmin@gmail.com`, `+91 - 9960984347`, `020-27600061-2222`), and navigation items live strictly inside the root `.html` files, `partials/`, and `data/`. Zero hardcoded Computer Engineering text or IT-prefixed shared classes exist in `style.css`, `site-components.js`, or `main.js`.

## 2. Folder Structure

```text
information-technology/
├── index.html                  # Home page (9-slide hero, KPI counters, notices, testimonials)
├── *.html                      # 52 inner pages (53 HTML pages total at root)
├── partials/
│   ├── site-header.html        # Top utility strip, PCCOE IT brand header, sticky navigation bar
│   ├── spotlight.html          # Shared Spotlight news ticker (injected below header on all pages)
│   ├── site-footer.html        # 4-column master footer, campus map, legal strip, back-to-top button
│   └── video-card.html         # IT Department Virtual Tour card
├── data/
│   └── faculty-data.js         # Structured JSON array (IT_FACULTY_DATA) of 25 faculty & industry profiles
├── assets/
│   ├── css/style.css           # Shared design system & component styles
│   ├── js/site-components.js   # Shared shell, spotlight & auto-sidebar loader
│   ├── js/main.js              # Interactive behaviors & accessibility controls
│   ├── images/                 # Local images organized by page slug or purpose
│   ├── pdf/                    # Local department PDFs (syllabi, calendars, timetables, BoS MoM, placements, FDPs)
│   ├── videos/                 # Local student feedback MP4 clips
│   └── vendor/bootstrap/       # Local Bootstrap 5.3.3 CSS & JS bundle
├── DOCS/
│   ├── README.md               # Developer guide
│   └── IT_Department_Website_Handover.pdf
├── _redirects                  # Netlify 301 redirects (/Training, /Stud_Satisfaction + 165 renamed images)
└── .htaccess                   # Apache rewrite rules for extensionless URLs & 301 image redirects
```

## 3. Asset Folder & Naming Rules

- **Asset Folder Structure:**
  - `assets/images/<page-slug>/` — Page-specific photos and collages (e.g., `assets/images/activities/`, `assets/images/faculty-profile/`, `assets/images/placements/`).
  - `assets/images/home/` (`home/slider/`, `home/events/`, `home/testimonials/`) — Home page banners, event flyers, and testimonial portraits.
  - `assets/images/logo/` — Institute, trust, department logos, and favicon.
  - `assets/pdf/` — All downloadable department PDFs (never renamed once linked).
  - `assets/videos/` — Local MP4 video clips under GitHub's `100 MB` limit.
  - External URLs must never be used for hosted images or documents (`rd_vid.mp4` on `research_facilities.html` is the sole temporary exception noted below).
- **Image Naming Rules:**
  - Lowercase ASCII only, words separated by single hyphens (`-`), no spaces, no underscores, no uppercase letters, and preserve the original file extension (`.jpg`, `.jpeg`, `.png`, `.webp`).
  - Name each image descriptively using words from the page content (e.g., `faculty-tanuja-patankar.jpg`, `machine-learning-laboratory.jpg`). If a multi-photo group lacks per-photo text descriptions, use `<page-name>-<NN>.<ext>` (for example, `nss-and-isr-01.png`).
  - Number multi-image series with two digits (`-01`, `-02`, ..., `-10`).
  - Use `faculty-<full-name>.<ext>` for faculty portraits and `<company-slug>.<ext>` for recruiter logos.

## 4. How to Add an Image

1. Name the optimized image following the rules above (e.g., `assets/images/activities/ai-workshop-2026-01.webp`). Check size first (`< 10 MB` recommended; never commit anything `>= 100 MB` to GitHub).
2. Place the file inside the matching `assets/images/<page-slug>/` folder (exact lowercase filename—Netlify and Linux servers are case-sensitive).
3. Reference it in HTML/JS using the relative path (`src="assets/images/activities/ai-workshop-2026-01.webp"`) with `loading="lazy"` on below-the-fold images and a descriptive `alt="..."` taken from the event heading, person's name, or caption on the page (use `alt=""` for purely decorative graphics; never use `"img"`, `"image"`, `"photo"`, or a filename).
4. If replacing and renaming an existing published image URL, add a `301` rule from the old path to the new path in **both** `_redirects` (`/assets/images/...  /assets/images/...  301`) and `.htaccess` (`RewriteRule ^assets/images/...$ /assets/images/... [R=301,L]`) so old bookmarks and search links continue working.

## 5. How to Run Locally

Because `assets/js/site-components.js` fetches `partials/*.html` asynchronously, **do not open `.html` files via `file://`**. Serve the repository root over HTTP:

```bash
python -m http.server 8000
```

Then open `http://localhost:8000/` in your browser.

## 6. How to Add a New Page

1. Copy any existing inner page (such as `about.html`) to a **lowercase** root filename (e.g., `new-page.html`).
2. Update `<title>`, `<meta name="description">`, `.breadcrumbs-nav`, `<h1 class="page-title">`, and `<p class="page-subtitle">`.
3. Set `data-pccoe-sidebar="<section>"` (`about`, `people`, `academics`, `research`, `student`, `placements`, `facilities`, or `activities`) on its sidebar slot. If the new page is a child sub-page not listed directly in the dropdown, add `data-pccoe-active="<parent>.html"` to `<div data-pccoe-header>`. The shared Spotlight ticker loads automatically via `site-components.js`.
4. Place the page markup inside `<div class="col-lg-9 col-md-8">` using Mayur's `.content-card` or `.card.shadow-sm.border-0.mb-4.overflow-hidden`, `.dab-table-wrap > .dab-table`, and `.pdf-card` components.
5. Add a link to the page inside the matching `<ul class="nav-dropdown">` in `partials/site-header.html` so both the main menu and the auto-generated sidebar include it automatically.

## 7. How to Deploy & Roll Back

- **Netlify Deployment:** Live hosting at `https://itpccoepune.netlify.app/` tracks branch `main` automatically (`Publish directory: .`, zero build command). Pushing a feature branch and opening a Pull Request on GitHub generates an isolated Netlify Deploy Preview before merging to `main`.
- **URL Preservation:** Netlify and Apache (`.htaccess`) serve `page.html` cleanly at `/page`. Mixed-case legacy URLs (`/Training`, `/Stud_Satisfaction`) and `165` renamed image URLs return `301` redirects via `_redirects` and `.htaccess`.
- **Rollback Checkpoints:** Tag `before-asset-update` (`e685993`) restores `main` prior to the 5 UI changes & asset localization release; `before-mayur-design` restores the pre-redesign baseline; `before-animation-update` marks the earliest checkpoint.

## 8. Remaining Items & Pending Department Confirmations

- **External Research Video (`rd_vid.mp4`):** `research_facilities.html` keeps the official external URL (`https://it.pccoepune.com/assets/videos/rd_vid.mp4`) on its link and `<iframe>` because the MP4 is `130.24 MB` (`136,563,079` bytes), exceeding GitHub's `100 MB` file size limit. Recommended action: re-host on YouTube and switch the embed URL.
- **Missing Flyer (`kalpataru-poster.pdf`):** `m-tech-it.html` points to `assets/pdf/kalpataru-poster.pdf`, which returned HTTP `404` on `https://it.pccoepune.com/assets/images/flyers/kalpataru-poster.pdf` and was not available locally. Upload the original PDF to `assets/pdf/kalpataru-poster.pdf` when recovered from the department.
- **Repository Files Over `10 MB`:** `assets/pdf/bos-mom-5.pdf` (`10.8 MB`) and `assets/pdf/pcet-brochure-2026.pdf` (`15.02 MB`) remain committed under GitHub's `100 MB` limit (`0` files over `50 MB`).
- **Unreferenced Local Files (`38` retained):** `35` legacy files in `assets/images/home/`, `2` PDFs in `assets/pdf/`, and `assets/images/README.md` are retained cleanly on disk without deletion.
- **Source Confirmations Kept from Prior Release:** Faculty filter `Visiting / Industry` for `Dr. R. Venkateswaran`, standardized spelling `Mr. Ramkrishna S. Vadali` in `data/faculty-data.js`, and omitted NBA Documents/Portal links (no official IT URL).
