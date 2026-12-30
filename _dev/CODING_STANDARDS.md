# PCCOE Department Sites — CSS, Bootstrap 5.3.3 & UI Coding Standards

**Audience:** Any developer or AI coding agent modifying [`pccoe-entc`](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-entc), [`pccoe-aiml`](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml), or [`pccoe-mca`](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca).

These rules exist so any contributor with zero prior context can read, modify, and hand off pages using **standard Bootstrap 5.3.3** without creating bloated custom CSS, inline-style clutter, or responsive regressions.

---

## 1. Core Principle: Bootstrap First, Custom CSS Last
Before writing **any** CSS rule or class:
1. **Check Bootstrap 5.3.3 utilities first** (grid, flex, spacing, borders, shadows, colors, typography, `object-fit`, `overflow`, `ratio`).
2. **Check Bootstrap 5.3.3 components second** (`.card`, `.accordion`, `.nav-tabs`, `.nav-pills`, `.modal`, `.table`, `.table-responsive`, `.alert`, `.badge`, `.btn`).
3. **Reuse from [`elements/`](file:///d:/INTERNSHIP/pccoe-dept-sites/elements/index.html) third** (check `common/` first before introducing any department-specific styling).
4. **Tier Hierarchy for Stat/Chip Cards & Common Utility Primitives:** Use **Tier-1 Primary `.metric-card`** for quantitative KPIs, IPR counts (text-only — no progress bars), placement metrics, and UG/PG/PhD establishment facts; use **Tier-2 `.facility-chip-card` / `.ejournal-card` / `.pccoe-media-box`** strictly for dense directories (6+ hardware, e-journal, MoU/CoE/SDW, or BOS function items) and bounded media containers; use unified **`.pccoe-pill*`** (`pccoe-pill`, `pccoe-pill-top`, `pccoe-pill-pdf`, `pccoe-pill-tag`) for scores/PDFs/tags and **`.pccoe-contact-list`** for department Contact Details across all 3 sites.

---

## 2. Strict Rules for Markup (`.php` / `.html`)

### 2.1 Zero Inline `style="..."` Attributes
- **DO NOT** write `style="..."` for colors, spacing, font sizes, borders, alignment, or `object-fit`.
  - Bad: `<h4 style="color: var(--pccoe-navy-darkest); margin-bottom: 12px;">`
  - Good: `<h4 class="text-navy-dark mb-3">`
  - Bad: `<img src="..." style="object-fit: cover; border-radius: 8px;">`
  - Good: `<img src="..." class="img-fluid object-fit-cover rounded-3">`
  - Bad: `<div style="background: #fffbeb; border-left: 4px solid var(--pccoe-gold-primary); padding: 12px 16px;">`
  - Good: `<div class="alert alert-warning border-0 border-start border-4 border-warning p-3 rounded-2">`
- Avoid inline styles even on media heights (`mh-240`, `mh-420`, `.ratio` classes) and avoid decorative progress breakdown bars on stat summary cards.

### 2.2 No `<style>` Blocks Inside Page Files
- **DO NOT** add `<style>...</style>` tags inside individual `.php` pages.
- The only allowed `<style>` block is the `<noscript>` fallback in `partials/head.php`.

### 2.3 Always Use Bootstrap 5.3.3 Components & Grids
| UI Need | Required Bootstrap Pattern | Forbidden Custom Pattern |
| --- | --- | --- |
| Multi-column card / PDF / recruiter / gallery grids | `.row.row-cols-1.row-cols-md-2.row-cols-lg-3.g-3` + `.col` + `.card.h-100` | Custom `display: grid` wrappers like `.pdf-grid`, `.mca-recruiter-grid` |
| Mission / PEO / PO / Objective lists | Single `.pccoe-outcome-card` container with `.pccoe-outcome-item` dividers + `.pccoe-outcome-code` | Dozens of separate stacked bordered `.outcome-row` / `.outcome-card` boxes |
| Lab / Campus Service lists | Clean `.content-card` + semantic `<ul class="mb-0">` bullets | Custom numbered flex bars (`.lab-list-view`) |
| Collapsible sections / FAQs | `.accordion.pccoe-accordion` — **first item `.show` only** | All items expanded or custom `.collapsible-header` JS+CSS |
| Tabs | `.nav.pccoe-tabs` + `.tab-content` + `.tab-pane` | Custom `.entc-tabs`/`.aiml-tabs`/`.mca-tabs` drift or `.nav-item { height: ... }` |
| Modals / Lightboxes | `.modal.fade` + `.modal-dialog.lightbox-dialog` + `.modal-content` | Separate Zoom/Full Image buttons or full-height stretched lightbox modals |
| Tables | `.table-responsive` > `<table class="table table-bordered align-middle pccoe-table mb-0">` | Table search JS inputs, row hover highlight fills, or non-responsive tables |
| Video & Google Drive embeds | Inspect actual video dimensions first: `.ratio.ratio-16x9`, `.ratio.ratio-4x3`, or `.ratio.ratio-drive-sidebar` (`>= 215px` height in sidebars); wrap `<video>` in `.ratio` | Assuming `ratio-16x9` blindly for 4:3 videos or fixed `<video height="240">` |

### 2.4 Headings & Semantic Structure
- Do **not** wrap extra decorative `<span>` tags inside or after `<h2>` page headings that break mobile wrapping. Use clean `<h2 class="h4 fw-bold text-primary mb-3">`.

---

## 3. Strict Rules for Stylesheets (`.css`)

### 3.1 Never Override Core Bootstrap Utility/Component Classes Globally
- **DO NOT** redefine `.row`, `.col-*`, `.modal-dialog`, `.modal-header`, `.btn`, `.card`, `.badge`, `.nav-item`, or `.tab-content` with layout-breaking rules (`!important`, fixed `height`, `display` overrides).
- Customize Bootstrap theme colors **only** through `:root` CSS variables (`--bs-primary`, `--bs-secondary`, `--bs-info`, `--bs-warning`, `--bs-body-bg`, `--bs-link-color`, `--bs-border-color`).

### 3.2 Namespace & Layer Custom CSS (`main.css` + `elements.css` + `<dept>-style.css`)
- **Clean Layered Stylesheet Structure:** Every site loads **external Bootstrap 5.3.3 CDN** first, then byte-identical **`assets/css/main.css`** (site shell: tokens, header, navbar, spotlight, sidebar, footer), then byte-identical **`assets/css/elements.css`** (all reusable page elements `#04`, `#06`, `#08`–`#36`), and finally its department stylesheet (**`assets/css/entc-style.css`**, **`assets/css/aiml-style.css`**, or **`assets/css/mca-style.css`**) in `partials/head.php`.
- Put shell/chrome changes in `main.css` and reusable component styles in `elements.css` (synced across all 3 sites and `elements/css/`); put department-only components in `<dept>-style.css`.
- **DO NOT** add one-off page patches at the bottom of `<dept>-style.css` to fix a broken Bootstrap class caused by an earlier custom rule — fix the root conflicting rule instead.

### 3.3 Avoid `!important`
- `!important` is forbidden in new CSS except inside accessibility/reduced-motion rules (`@media (prefers-reduced-motion: reduce)`) or `<noscript>` fallbacks.

### 3.4 Keep Custom CSS Organized & Minimal
- Do not duplicate rules across `main.css`, `elements.css`, and `<dept>-style.css`.
- Do not add dead/unused CSS from external templates (Flowbite, Splide, legacy `style.css`). Only `partials/head.php` should load stylesheets (`main.css` + `elements.css` + `<dept>-style.css`).

---

## 4. Responsiveness & Performance Checklist (Required Before Finishing Any Edit)
Every agent or developer making UI changes **must** verify:
1. **No Horizontal Overflow:** Test at `375px` (mobile), `768px` (tablet), `1024px`, and `1440px`. `document.documentElement.scrollWidth <= window.innerWidth` must hold at every scroll position (including when the sticky navbar scrolls out of view).
2. **Images & Media:**
   - Use `.webp` images, `loading="lazy"` (below the fold), `img-fluid`, and `object-fit-cover` / `object-fit-contain`.
   - Wrap `<iframe>` embeds (YouTube, Google Maps) in Bootstrap `.ratio.ratio-16x9` (or `.ratio.ratio-4x3`) so they scale cleanly on all viewports.
3. **Tables:** Always wrap data tables in `<div class="table-responsive">`.
4. **PHP Validation:** Run `php -l <file>` on every modified `.php` file.
5. **No Extra Requests:** Do not add new CDN libraries (Tailwind, Flowbite, jQuery plugins, etc.) — Bootstrap 5.3.3 + Font Awesome 6.5.1 are the only approved frontend frameworks.
