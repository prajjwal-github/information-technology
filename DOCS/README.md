# Department of Information Technology – PCCOE Pune (Developer Handover)

Static website for the **Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune**, built using **HTML5, CSS3, Bootstrap 5, Vanilla JavaScript, and Font Awesome** (no PHP, no frameworks, no build step).

## 1. Design Source & Architecture

- **Unified Design System:** Adopted from the PCCOE departmental reference design (`MayurKharat0390/PCCOE-Computer-Dept`) so all PCCOE departments share one consistent visual identity, `:root` CSS tokens, layout structure, and reusable shell architecture.
- **Department-Agnostic Shared Assets:**
  - `assets/css/style.css` — `:root` design tokens, typography (`Outfit` + `Plus Jakarta Sans`), top strip, brand header pill, cerulean sticky navigation, spotlight bar, hero slider, KPI counters, sidebars, footer, page banners, cards, tables, accordions, PDF cards, and accessibility rules (`prefers-reduced-motion`, high contrast, `A-/A/A+`). Includes in-palette WCAG AA contrast refinements (`.nav-link-btn` `#ffffff`, darker gradient on `.sidebar-header.accent` / `.glance-btn`, `--pccoe-navy` badges & testimonial roles, `#fde047` notice link).
  - `assets/js/site-components.js` — Reusable loader for `[data-pccoe-header]`, `[data-pccoe-footer]`, `[data-pccoe-video]`, and `[data-pccoe-sidebar]`. Sidebars auto-generate from matching top-level dropdown menus in `partials/site-header.html`; child sub-pages pass `data-pccoe-active="<parent>.html"` on `[data-pccoe-header]`.
  - `assets/js/main.js` — Sticky nav, mobile drawer & accordions, hero slider & touch swipe, testimonial carousel & `"Read more"` toggle, KPI counters, back-to-top, accessibility font scale & high-contrast persistence, notice board auto-scroll, welcome FDP popup, and reusable `window.PCCOE_UI` directory helpers.
- **Department Content Separation:** All IT copy, photos, faculty records (`data/faculty-data.js`), PDFs, contacts (`Pccoeitdept@gmail.com`, `pccoeadmin@gmail.com`, `+91 - 9960984347`, `020-27600061-2222`), and navigation items live strictly inside the root `.html` files, `partials/`, and `data/`. Zero hardcoded Computer Engineering text or IT-prefixed shared classes exist in `style.css`, `site-components.js`, or `main.js`.

## 2. Folder Structure

```text
information-technology/
├── index.html                  # Home page (spotlight ticker, 9-slide hero, KPI counters, notices, testimonials)
├── *.html                      # 52 inner pages (53 HTML pages total at root)
├── partials/
│   ├── site-header.html        # Top utility strip, PCCOE IT brand header, sticky navigation bar
│   ├── site-footer.html        # 4-column master footer, campus map, legal strip, back-to-top button
│   └── video-card.html         # IT Department Virtual Tour card
├── data/
│   └── faculty-data.js         # Structured JSON array (IT_FACULTY_DATA) of 25 faculty & industry profiles
├── assets/
│   ├── css/style.css           # Shared design system & component styles
│   ├── js/site-components.js   # Shared shell & auto-sidebar loader
│   ├── js/main.js              # Interactive behaviors & accessibility controls
│   ├── images/                 # Local images organized by page slug
│   ├── pdf/                    # Local department PDFs (syllabi, calendars, timetables, BoS MoM, placements, FDPs)
│   ├── videos/                 # Local student feedback MP4 clips
│   └── vendor/bootstrap/       # Local Bootstrap 5.3.3 CSS & JS bundle
├── DOCS/
│   ├── README.md               # Developer guide
│   └── IT_Department_Website_Handover.pdf
├── _redirects                  # Netlify 301 redirects (/Training, /Stud_Satisfaction -> lowercase)
└── .htaccess                   # Apache rewrite rules for extensionless & mixed-case URLs
```

## 3. How to Run Locally

Because `assets/js/site-components.js` fetches `partials/*.html` asynchronously, **do not open `.html` files via `file://`**. Serve the repository root over HTTP:

```bash
python -m http.server 8000
```

Then open `http://localhost:8000/` in your browser.

## 4. How to Add a New Page

1. Copy any existing inner page (such as `about.html`) to a **lowercase** root filename (e.g., `new-page.html`).
2. Update `<title>`, `<meta name="description">`, `.breadcrumbs-nav`, `<h1 class="page-title">`, and `<p class="page-subtitle">`.
3. Set `data-pccoe-sidebar="<section>"` (`about`, `people`, `academics`, `research`, `student`, `placements`, `facilities`, or `activities`) on its sidebar slot. If the new page is a child sub-page not listed directly in the dropdown, add `data-pccoe-active="<parent>.html"` to `<div data-pccoe-header>`.
4. Place the page markup inside `<div class="col-lg-9 col-md-8">` using Mayur's `.content-card` or `.card.shadow-sm.border-0.mb-4.overflow-hidden`, `.dab-table-wrap > .dab-table`, and `.pdf-card` components.
5. Add a link to the page inside the matching `<ul class="nav-dropdown">` in `partials/site-header.html` so both the main menu and the auto-generated sidebar include it automatically.

## 5. How to Deploy & Roll Back

- **Netlify Deployment:** Live hosting at `https://itpccoepune.netlify.app/` tracks branch `main` automatically (`Publish directory: .`, zero build command). Pushing a feature branch and opening a Pull Request on GitHub generates an isolated Netlify Deploy Preview before merging to `main`.
- **URL Preservation:** Netlify and Apache (`.htaccess`) serve `page.html` cleanly at `/page`. Mixed-case legacy URLs `/Training` and `/Stud_Satisfaction` redirect to lowercase via `_redirects`.
- **Rollback Checkpoints:** Git tag `before-mayur-design` restores the exact pre-redesign state of `main` (`7eb7bac`), and `before-animation-update` marks the prior baseline.

## 6. Known Source Notes & Pending Department Confirmations

- **Faculty Filter Pill (`Visiting / Industry`):** Added for `Dr. R. Venkateswaran` (`Persistent Systems Limited`, blank designation matching official site) so the `Assistant Professors (20)` filter and designation search match cleanly (`20` Assistant Professors total). Confirm with HOD whether to keep this 5th pill or group him differently.
- **Spelling Standardized to `Vadali`:** Standardized `Mr. Ramkrishna S. Vadali` in `data/faculty-data.js` (the live PHP site shows `Vadali` in headings, email, and personal site URL, alongside a `Vadalii` typo inside the card body).
- **Large Video & Official Site Gaps:** `research_facilities.html` streams `rd_vid.mp4` (`130.2 MB`) remotely due to GitHub's `100 MB` file limit; `NBA Documents` / `NBA Portal` remain omitted (no official IT link); no standalone PhD, FDP, Tutorial Room, or International Relations pages exist on `it.pccoepune.com`; `kalpataru-poster.pdf` returns HTTP 404 on the official source.
