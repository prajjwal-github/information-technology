# PCCOE Department Sites — Code Regulations

**Scope:** Mandatory rules for any human developer or AI coding agent creating or editing UI components across [`pccoe-entc`](../pccoe-entc), [`pccoe-aiml`](../pccoe-aiml), [`pccoe-mca`](../pccoe-mca), and [`elements/`](./index.html).  
*(Synchronized with root [`CODING_STANDARDS.md`](../CODING_STANDARDS.md).)*

---

## 1. Golden Rule: Bootstrap 5.3.3 First, Custom CSS Last

Before introducing **any** custom class or stylesheet rule:
1. Check **Bootstrap 5.3.3 layout & utility classes** (`container`, `row`, `row-cols-*`, `col-*`, `g-*`, `d-flex`, `gap-*`, `p-*`, `m-*`, `border*`, `rounded-*`, `shadow-sm`, `object-fit-cover`, `ratio`).
2. Check **Bootstrap 5.3.3 native components** (`.card`, `.accordion`, `.nav-tabs`, `.nav-pills`, `.modal`, `.table`, `.table-responsive`, `.badge`, `.alert`, `.btn`).
3. Only reach for custom CSS from `assets/css/main.css` (shell) and `assets/css/elements.css` (reusable components) for institutional chrome and specialized cards (`brand-header`, `site-navigation`, `broad-hero-section`, `sitemap-sidebar-card`, `faculty-card`, `pdf-card`, `glance-card`, `metric-card`, `pccoe-outcome-card`).
4. **Clean Layered CSS Split:** Load external **Bootstrap 5.3.3** first, then byte-identical **`assets/css/main.css`** (shell: head/header/navbar/spotlight/sidebar/footer), then byte-identical **`assets/css/elements.css`** (all other common elements), then department-only **`assets/css/entc-style.css`** / **`aiml-style.css`** / **`mca-style.css`**. Never re-introduce a monolithic `style.css` or `common.css`.

---

## 2. Two-Tier Card Hierarchy Rule: Primary Metric (#14) vs Compact Chip (#22)

1. **Tier 1 (Primary) — `.metric-card` (Element #14):**
   - **Higher visual priority** (`5px` vertical left accent border, `48px` icon tile, `Outfit` display heading).
   - **Use for:** Quantitative KPIs, placement rates/packages, IPR Patent & Copyright counts (text-only — **no progress bars**), UG/PG/PhD establishment milestones (`pccoe-entc/hod-desk.php`), and primary strategic pillars. Max `3`–`6` per block.
2. **Tier 2 (Secondary) — `.facility-chip-card` / `.ejournal-card` / `.pccoe-media-box` (Element #22):**
   - **Lower visual weight** (`3px` slim left border, `36px` icon or `30px` numeric `.facility-chip-num`, compact padding).
   - **Use ONLY for:** Dense directories of **6+ hardware/equipment kits, subscribed e-journals, MoU partners, CoE lists, SDW/BOS functional tiles** (`pccoe-entc/infrastructure.php`, `industry-interaction.php`, `student-development-welfare.php`, `pccoe-mca/governance.php`), clean `<ul>` lab lists, and bounded media frames (`.pccoe-media-box`). Never use Tier-2 chips on HOD Desk pages or for high-level numeric KPIs.
3. **Common Pills & Uniform Contact Channels (#25 & #26):**
   - Use **`.pccoe-pill`** / **`.pccoe-pill-top`**, **`.pccoe-pill-pdf`**, and **`.pccoe-pill-tag`** across all 3 sites instead of per-site badge classes.
   - Use **`.pccoe-contact-list`** / **`.pccoe-contact-item`** for Address/Phone/Email channels identically on `pccoe-entc/contact.php`, `pccoe-aiml/contact.php`, and `pccoe-mca/contact-us.php`.

---

## 3. Strictly Forbidden Patterns

### 3.1 Zero Inline `style="..."` Attributes
- **Forbidden:** `<h4 style="color: #073860; margin-bottom: 12px;">` -> Use `<h4 class="text-navy-dark mb-3">`
- **Forbidden:** `<img src="..." style="max-height: 240px; object-fit: cover;">` -> Use `<img src="..." class="img-fluid mh-240 object-fit-cover rounded-3">`
- **Forbidden:** `<div class="progress">...` decorative summary breakdown bars under IPR/Stat tiles — display crisp text metrics inside `.metric-card` tiles only.

### 3.2 Zero `<style>` Tags Inside `.php` Content Pages
- Never embed `<style>...</style>` blocks inside individual `.php` pages.

### 3.3 Never Override Core Bootstrap Classes Globally
- Always scope custom nav/modal/accordion selectors (`.site-navigation .nav-item`, `.modal-dialog.lightbox-dialog`, `.pccoe-accordion .accordion-button`).

### 3.4 Zero `!important` Flags
- Forbidden in new component CSS outside high-contrast accessibility modes (`body.high-contrast` / `body.contrast-high`), `@media (prefers-reduced-motion: reduce)`, and `<noscript>` fallbacks.

### 3.5 Mandatory Component & Media Standards

| Need | Approved Pattern | Forbidden Pattern |
| --- | --- | --- |
| Multi-column cards / PDFs / recruiters / galleries | `.row.row-cols-1.row-cols-md-2.row-cols-lg-3.g-3` + `.col` | Custom per-page `display: grid` wrappers (`.mca-recruiter-grid`, etc.) |
| Mission / PEO / PO / Objective rows | Single outer `.pccoe-outcome-card` border with clean internal `.pccoe-outcome-item` dividers + `.pccoe-outcome-code` | Dozens of separate stacked `.outcome-row` / `.outcome-card` boxes |
| Laboratory & Facility lists | Clean `.content-card` + semantic `<ul class="mb-0">` bullets (MCA pattern) | Custom numbered horizontal rows (`.lab-list-view`) |
| Pill Tab Switcher | `<ul class="nav pccoe-tabs" role="tablist">` + Bootstrap `.tab-content` | Separate mismatched tab classes (`.entc-tabs`, `.aiml-tabs`, `.mca-tabs`) |
| Data tables | `<div class="table-responsive"><table class="table table-bordered align-middle pccoe-table">` | Table search JS inputs, row hover fill effects, or non-responsive tables |
| Accordions | `<div class="accordion pccoe-accordion">` — **first item `.show` only**, rest collapsed | Multiple items expanded by default or custom `.collapsible-header` JS+CSS |
| Video & Google Drive embeds | Inspect actual video aspect ratio first: `.ratio.ratio-16x9` (widescreen), `.ratio.ratio-4x3` (legacy 4:3 lectures), or `.ratio.ratio-drive-sidebar` (`min-height: 215px` for narrow sidebars so Drive controls never clip); wrap `<video>` in `.ratio` | Assuming `ratio-16x9` blindly for 4:3 videos, fixed pixel `<video height="240">`, or cramming Google Drive web player into `<170px` sidebar boxes |
| Image lightbox | Shared `#lightboxModal` with `.modal-dialog.lightbox-dialog` fitted around the image | Separate `"Open Full Image"` / `"Zoom View"` buttons |
| Captions & Headings | Clean document title only on PDF cards; clean `<h2>` titles without trailing `<span>` clutter | `"Click to download"` filler copy or trailing inline badges inside `<h2>` |

---

## 4. Pre-Merge Verification Gate

Before finishing any edit:
1. **PHP Syntax:** Run `php -l <file.php>` — `0` errors.
2. **Responsive Overflow Check:** Verify at `375px`, `768px`, `1024px`, and `1440px` (`document.documentElement.scrollWidth <= window.innerWidth` at top, mid, and bottom scroll).
3. **Video / Iframe Check:** Confirm every embedded `<iframe>` and `<video>` matches its stream ratio without letterbox clipping or control-bar overflow.
4. **Cross-Site Uniformity:** Header, accreditation strip (text-only), quick-access dock, footer social links, and portal sidebar match the common shell.
