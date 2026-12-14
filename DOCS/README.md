# Department of Information Technology – PCCOE Pune (Developer Handover)

Static website for the **Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune**, built using **HTML5, CSS3, Bootstrap 5, Vanilla JavaScript, and Font Awesome** (zero PHP, zero build step).

## 1. Folder Structure

```text
information-technology/
├── index.html                  # Home page (full-width hero, spotlight ticker, KPI counters, notices)
├── *.html                      # 52 inner pages (53 HTML pages total at root)
├── partials/                   # Shared UI components loaded via fetch()
│   ├── site-header.html        # Top utility strip, pill-badged brand header, sticky navigation bar
│   ├── site-footer.html        # 4-column master footer, campus map, legal strip, back-to-top button, quick search modal
│   ├── video-card.html         # IT Department Virtual Tour card
│   └── sidebar-*.html          # Section sidebars (about, people, academics, research, student, placements, facilities, activities)
├── data/
│   └── faculty-data.js         # Structured dataset of 25 faculty profiles
├── assets/
│   ├── css/
│   │   ├── style.css           # Design tokens (:root CSS variables), shared header/footer, accessibility & motion rules
│   │   ├── home.css            # Full-width hero, KPI strip, notices & home page sections
│   │   └── pages.css           # Inner page banner, sidebar, panels, tables, accordions, grids
│   ├── js/
│   │   ├── components.js       # Loads partials/, marks active nav/sidebar links, builds Ctrl+K search index
│   │   └── main.js             # Sticky nav, mobile drawer, full-width hero slider/swipe, scroll progress, reveal/counter observers, quick search, font scale & contrast controls
│   ├── images/                 # Local department images grouped by page slug
│   ├── pdf/                    # Local department PDFs (syllabi, calendars, timetables, BoS MoM, placements, publications, FDPs)
│   ├── videos/                 # Local alumni feedback MP4 videos
│   └── vendor/bootstrap/       # Local Bootstrap 5.3.3 CSS & JS bundle
├── DOCS/
│   ├── README.md               # This handover guide
│   └── IT_Department_Website_Handover.pdf
├── _redirects                  # Netlify 301 redirects (/Training, /Stud_Satisfaction -> lowercase)
└── .htaccess                   # Apache rewrite rules for extensionless & mixed-case URLs
```

## 2. How to Run Locally

Because `assets/js/components.js` loads `partials/*.html` via `fetch()`, **do not open `.html` files directly via `file://` (double-clicking)**. Run a local static web server from the repository root:

```bash
python -m http.server 8000
```

Then open `http://localhost:8000/` in your browser.

## 3. How to Update Shared Elements & Content

| What to update | File to edit |
|---|---|
| Colours, fonts, spacing, shadows | `:root` variables at the top of `assets/css/style.css` |
| Header, top strip, navigation menu | `partials/site-header.html` |
| Spotlight ticker & hero slides | `index.html` |
| Footer contacts, links, campus map | `partials/site-footer.html` |
| Section sidebar links | Corresponding `partials/sidebar-*.html` |
| Virtual tour video card | `partials/video-card.html` |
| Faculty profiles (add/edit/remove) | `data/faculty-data.js` |
| Page text, tables, or notices | The corresponding root `.html` file inside `<!-- ===== PAGE CONTENT START ===== -->` |

## 4. How to Add a New Page

1. Copy any existing inner page (for example, `about.html`) and save it at the repo root with a **lowercase** filename (e.g., `new-page.html`).
2. Update `<title>`, `<meta name="description">`, `<h1 class="it-page-hero-title">`, and the breadcrumb trail.
3. Set `data-sidebar="<section>"` on `<nav id="side-menu" ...>` (where `<section>` matches one of `partials/sidebar-*.html`: `about`, `people`, `academics`, `research`, `student`, `placements`, `facilities`, or `activities`).
4. Replace the markup between `<!-- ===== PAGE CONTENT START ===== -->` and `<!-- ===== PAGE CONTENT END ===== -->`.
5. Add the page to `partials/site-header.html` (if it belongs in the main menu), the corresponding `partials/sidebar-*.html`, and `map` in `assets/js/components.js` so active states and `Ctrl+K` quick search include it automatically.

## 5. Static Hosting Notes & Official Site Gaps

- **URL preservation**: Netlify and Apache (`.htaccess`) serve `page.html` at `/page`. Mixed-case legacy URLs `/Training` and `/Stud_Satisfaction` redirect to `/training` and `/stud_satisfaction` via `_redirects` and `.htaccess`.
- **Large video exception**: `research_facilities.html` streams `https://it.pccoepune.com/assets/videos/rd_vid.mp4` (`130.2 MB`) remotely because it exceeds GitHub's `100 MB` per-file limit.
- **Rollback checkpoint**: Git tag `before-animation-update` marks the pre-animation / pre-header-alignment release.
- **Hero slide images (`1400 × 500`)**: All 9 slider photos in `assets/images/home/slider/` have 500px vertical height (`2.8:1` wide banner ratio), including 4 pre-padded collage banners (`btech-batch-2024-25.webp`, `final-year-btech-batch-2024-25.webp`, `akshardhara-inauguration.webp`, `fy-mtech-induction.webp`). Replacing them with high-resolution (`1920 × 1080` or `16:9`) originals will let the full-width hero fill edge-to-edge vertically without ambient sidebars.
- **Official source gaps**:
  - `Ph. D IT Engineering`: commented out on the official site (`javascript: alert(in progress)`); no PhD page exists on `it.pccoepune.com`.
  - `Tutorial Room` (`href=""`) and `international-relations` (HTTP 404) have no content on `it.pccoepune.com`.
  - `kalpataru-poster.pdf` (linked from `m-tech-it.html`) returns HTTP 404 on `it.pccoepune.com`.
