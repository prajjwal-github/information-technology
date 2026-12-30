# How to Use the PCCOE Department Elements Library

A unified, Bootstrap 5.3.3–first UI component library covering **100% of live components** across [`pccoe-entc`](../pccoe-entc), [`pccoe-aiml`](../pccoe-aiml), and [`pccoe-mca`](../pccoe-mca).

---

## 1. Directory Structure

```text
elements/
├── index.html                  # Searchable visual catalog + HTML / CSS / Bundle copy buttons
├── css/
│   ├── main.css                # Byte-identical site shell CSS (tokens, header, navbar, spotlight, sidebar, footer)
│   ├── elements.css            # Byte-identical reusable page elements CSS (#04, #06, #08-#36)
│   └── pccoe-elements.css      # Catalog preview CSS (includes *-new showcase styles)
├── HOW_TO_USE.md               # This integration handbook
├── CODE_REGULATIONS.md         # Mandatory Bootstrap 5.3.3, CSS Split & Video Ratio rules
├── common/                     # Shared elements across ENTC, AI&ML, and MCA (36 components)
├── aiml-new/                   # Live widgets currently unique to pccoe-aiml (1 component)
├── mca-new/                    # Live widgets currently unique to pccoe-mca (2 components)
└── entc-new/                   # Live widgets currently unique to pccoe-entc (3 components)
```

### Live Department Layered CSS Architecture

Each department site loads external Bootstrap 5.3.3 first, followed by three clean local layers in `partials/head.php`:
1. **`assets/css/main.css`** — Byte-identical site shell stylesheet (`:root` tokens, base resets, Top Strip, Brand Header, Sticky Navbar, Spotlight Ticker, Portal Sidebar, Master Footer & Quick-Access Bar).
2. **`assets/css/elements.css`** — Byte-identical reusable page elements stylesheet (`#04`, `#06`, `#08`–`#36`: Hero Slider, Content Cards, Accordions, Tables, Faculty/Metric/PDF/Glance Cards, Galleries, Forms, Modals, Utilities).
3. **Department Override File** — Loads last for department-specific components (`entc-new` / `aiml-new` / `mca-new`):
   - `pccoe-entc/assets/css/entc-style.css`
   - `pccoe-aiml/assets/css/aiml-style.css`
   - `pccoe-mca/assets/css/mca-style.css`

---

## 2. Category Taxonomy: `common` vs `*-new`

| Category Tab | Count | Meaning & Usage Rule |
| --- | --- | --- |
| **common** | 36 | Core shell, unified Hero Slider/Stage, Sidebar, Content Cards/Lists, Accordions + Expand/Collapse Toolbar, Tables, Faculty/PDF/Glance Cards, Tier-1 Metric Cards, Tier-2 Chips/Lists/Media Box, Pill Tabs, Responsive Video Stack, Recruiter Logo Grid, Single-Border Outcome List, Checked Feature Lists, Pill Badges & Action Pills, Contact Channels List, Directory Search & Filter Pill Toolbar, Inline Split Photo Carousel, Typography (`h1`–`h6`), Responsive Images/Figures, Buttons/CTAs, Alerts/Blockquotes, Forms/Inputs, Info Modals, Ordered/Flush Lists, and Surface/Color Utilities. **Always reuse from `common` first.** |
| **aiml-new** | 1 | Gold Co-Teaching/FDP Meta Box (`.fdp-meta-box`). |
| **mca-new** | 2 | Book Cover Showcase Card (`.mca-book-card`) and Sidebar Notice Clock Feed (`.notice-feed`). |
| **entc-new** | 3 | Homepage Highlights & Action Tiles (`.highlights-panel`, `.about-action-card`), Dual Portal Callout Banners (`.portal-callout-card`), and Vertical Icon Feature Cards (`.program-card`). |

> **Promotion Rule:** Whenever any widget in `aiml-new/`, `mca-new/`, or `entc-new/` gets reused in a second department site, promote it into `common/`.

---

## 3. Where to Use Each Element (Context Quick Reference)

Every card inside [`elements/index.html`](./index.html) lists **Where Used (Examples)** badges and indexes those page names in search. Quick developer lookup by page type:

| Page / Section Need | Element(s) to Pick | Example Pages in Production |
| --- | --- | --- |
| **Site Header, Nav, Footer, Quick Dock** | `#01` Top Strip, `#02` Brand Header, `#03` Sticky Nav, `#05` Spotlight, `#06` Page Banner, `#07` Sidebar, `#17` Footer | `partials/header.php`, `partials/spotlight.php`, `partials/sidebar.php`, `partials/footer.php` |
| **Homepage Hero & Dept Spotlights** | `#04` Hero Slider / Gradient Stage, `#13` Glance Feature & HOD Card, `#14` Tier-1 Metrics, `#15` Testimonials | `index.php` across ENTC, AI&ML, and MCA; `research-innovation.php` |
| **HOD / Coordinator Desks** | `#18` HOD & Coordinator Split Desk, `#14` Intake/Milestone Metrics | `hod-desk.php`, `about-mca.php`, `academic-coordinator.php`, `phd-coordinator-desk.php` |
| **Faculty / Staff / B.Tech Coordinators** | `#11` Faculty Profile Card Grid + `#27` Directory Filter Pill Toolbar | `faculty-profile.php`, `faculty.php`, `admin-staff.php`, `btech-entc.php`, `board-of-studies.php` |
| **Vision, Mission, PEO, PO & Highlights** | `#23` Single-Border Outcome Card + `#09` Accordion List (with Expand/Collapse Toolbar) | `about.php`, `about-department.php`, `vision-mission-peo.php`, `mtech-entc.php`, `phd-entc.php` |
| **Syllabus, Calendars & BOS Records** | `#12` Compact PDF Grid, `#10` Responsive Data Table, `#25` Unified Pills (`pccoe-pill-pdf` / `pccoe-pill-tag`) | `syllabus.php`, `syllabi.php`, `academic-calendar.php`, `downloads.php`, `governance.php` |
| **Labs, MoUs, CoEs & E-Journals** | `#22` Tier-2 Chips, Bulleted Lab Lists & `.pccoe-media-box` (`#22` for 6+ partner/facility items; `#14` for numeric KPIs) | `infrastructure.php`, `industry-interaction.php`, `student-development-welfare.php`, `about-department.php` |
| **Placements, Recruiters & Toppers** | `#14` Tier-1 KPIs, `#21` Recruiter Logo Wall, `#19` Pill Tabs, `#25` Rank Pills (`.pccoe-pill`) | `pccoe-mca-training-and-placement.php`, `placement.php`, `btech-entc.php`, `mtech-academics.php` |
| **Events, Galleries, Videos & Contact** | `#16` Gallery + Lightbox, `#28` Inline Split Carousel, `#20` Aspect-Matched Video Embeds, `#26` Contact Channels Card | `dolphinlabs.php`, `teaching-learning.php`, `learning-resources.php`, `contact.php`, `contact-us.php` |

## 4. Card Hierarchy & Video Ratio Quick Reference

1. **Tier-1 Primary (`.metric-card`) vs Tier-2 Chip (`.facility-chip-card`):**
   - Use **Tier-1 `.metric-card`** (`common/14-metric-counter-cards.html`) for KPI counts, placement stats, UG/PG/PhD milestones, and IPR patent/copyright totals (text-only, no progress bars).
   - Use **Tier-2 `.facility-chip-card`** (`common/22-facility-chips-lists.html`) strictly for dense `6+` partner/MoU/CoE/cell directories, BOS function tiles, hardware kits, e-journal inventories, clean lab lists, and `.pccoe-media-box` visual frames.
   - Use **Unified Contact Channels (`.pccoe-contact-list`)** (`common/26-contact-channels-card.html`) across all contact pages, and **Unified Pill Badges (`.pccoe-pill` / `.pccoe-pill-pdf` / `.pccoe-pill-tag`)** (`common/25-pills-badges.html`) for ranks, tags, and inline PDFs.
2. **Video & Google Drive Ratios (`common/20-responsive-video-embeds.html`):**
   - Inspect every embed's natural dimensions before choosing the Bootstrap wrapper: `.ratio.ratio-16x9` for widescreen videos, `.ratio.ratio-4x3` for 4:3 academic lectures, or `.ratio.ratio-drive-sidebar` inside narrow sidebar cards (`>= 215px` vertical clearance so Google Drive controls never clip).

---

## 5. Copying Elements via `elements/index.html`

1. Open `elements/index.html` via a local HTTP server (e.g., `php -S 127.0.0.1:8125` from repo root -> `http://127.0.0.1:8125/elements/index.html`).
2. Switch category pills (`All Elements`, `common`, `aiml-new`, `mca-new`, `entc-new`) or search by keyword / Bootstrap class (e.g., `.table-responsive`, `ratio-4x3`, `outcome`, `recruiter`).
3. Click one of the three copy buttons on any element card:
   - **`Copy HTML / Bootstrap`** — Portable markup using `assets/images/...` paths.
   - **`Copy CSS`** — Minimal component CSS rules only.
   - **`Copy Entire Element`** — Self-contained `:root` + `<style>` + HTML (+ optional `<script>`).

---

## 6. Pre-Commit Checklist

- [ ] No inline `style="..."` added anywhere in markup.
- [ ] Every `<table>` sits inside `<div class="table-responsive">` (zero search JS / row hover highlight).
- [ ] Every `<iframe>` / `<video>` sits inside its probed `.ratio` wrapper (`.ratio-16x9`, `.ratio-4x3`, or `.ratio-drive-sidebar`).
- [ ] Only item 1 of `.accordion` carries `.show`.
- [ ] Mission / PEO / PO items use a single `.pccoe-outcome-card` container instead of stacked `.outcome-row` boxes.
- [ ] Verified with `php -l` and `scrollWidth <= window.innerWidth` at `375px`, `768px`, `1024px`, and `1440px`.
