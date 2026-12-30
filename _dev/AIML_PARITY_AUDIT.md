# PCCOE IT Department — AIML Parity & Image Alignment Audit (Phase 1)

**Repo:** `https://github.com/prajjwal-github/information-technology` (`main` = `20ecc8d`, tag `before-aiml-parity`, branch `aiml-parity`)  
**Reference:** `soo-sapkal/pccoe-dept-sites` (`f975a7c` — `pccoe-aiml` primary, `pccoe-entc` secondary) + `E:\Downloads\pccoe-dev-prerequisites`

---

## 1. Core Stylesheet SHA-256 Comparison

Soham's latest `assets/css/main.css` and `assets/css/elements.css` are byte-identical across `pccoe-aiml`, `pccoe-entc`, `pccoe-mca`, and `elements/css/`, whereas IT currently holds older copies:

| File | Location | SHA-256 | Line Count / Size | Status |
| --- | --- | --- | --- | --- |
| `main.css` | `pccoe-aiml` / `entc` / `mca` / `elements` | `BDB2DE97BCAF0AC26CB1F25F4F385F5C8839DB307702291616DDC19E0D56CFC4` | `2164` lines (`49,672 B`) | Target latest |
| `main.css` | IT (`E:\information-technology-main`) | `473872984CDCDDD54B98D071B8D192E82A0A9A56B882289159220D4974B71B2D` | `2045` lines (`45,174 B`) | **Outdated (replace)** |
| `elements.css` | `pccoe-aiml` / `entc` / `mca` / `elements` | `E649BD7C2559A30E1D4845CFCA2D9C0D9835976764FB381969B50D1D485B40A1` | `3639` lines (`81,307 B`) | Target latest |
| `elements.css` | IT (`E:\information-technology-main`) | `11662D31B4F8A03C7CC091028DE8E0DE2DF2F9F007DD0B2605349EB25A381A60` | `3630` lines (`77,466 B`) | **Outdated (replace)** |

**Key `main.css` & `elements.css` updates in `f975a7c`:**
- `.top-strip-inner` compact single-row desktop layout (`min-height: 36px`, `flex-wrap: nowrap`, responsive shrink at `<= 1199.98px`, clean wrap at `<= 991.98px`).
- `--pccoe-navy-mid` deepened from `#0284c7` to `#02689e`, `--bs-code-color: #a61e61`, `--bs-link-color-rgb: 3, 90, 145` for WCAG AA contrast.
- `.ticker-control` circular pause/play button + `.spotlight-ticker-viewport.manual` horizontal snap-scroll mode (`<= 575.98px`), plus `width: max-content; white-space: nowrap` now built into `main.css`.
- `.department-toggle` mobile sidebar drawer toggle (`<= 991.98px`).
- `.footer-map-container` enlarged (`height: 170px; width: 100%; max-width: 100%; border-radius: 6px`).
- `.pccoe-quick-access-bar` hidden at `<= 1479.98px` so floating social icons never collide with centered containers on laptops.
- `elements.css`: `.content-card > .content-card-header:first-child { margin: -24px -28px 16px; }` (`-18px -16px 16px` at `<= 640px`) and `min-width: 0; overflow-wrap: anywhere` on `.content-card` and `.pdf-card-left`.

---

## 2. Partial-by-Partial & JS Diff (AIML + ENTC Shell vs IT)

| File / Module | AIML / ENTC (`f975a7c`) | IT Current State | Action Needed in Phase 2 |
| --- | --- | --- | --- |
| `partials/head.php` | Sets `viewport`, `view-transition`, title, description, keywords, canonical, theme-color `#035a91`, favicons, Outfit/Jakarta + FA 6.5.1 + Bootstrap 5.3.3 (`main.css`, `elements.css`, `<dept>-style.css`), `<noscript>` fallback | Has local Bootstrap 5.3.3 (`assets/vendor/bootstrap/`), `includes/bootstrap.php`, OG + canonical + robots + favicon | Keep local Bootstrap 5.3.3 (own-assets rule, flag in report) and SEO/bootstrap hooks; match link/script structure and add `pccoe-dept` meta parity |
| `partials/header.php` (Top Strip) | Skip link (`Skip to main content`), phone, email, Admission Enquiry / FTO / NIRF / AICTE links, `A- / A / A+ / Contrast` buttons; **no `.top-social-group` in top strip** | Has extra `.top-social-group` icons inside `.top-contact-info` | Remove `.top-social-group` from top strip (5 social links remain in Footer Col 1 & Quick Access Bar) for exact AIML computed-style parity; keep IT phone/email/links |
| `partials/header.php` (Brand Header) | Left PCCOE logo (`width/height="300"`), Center trust + college (`h1` on `index.php`, `div` on inner pages) + `h2.dept-title-text` (or div) + plain `.accreditation-ribbon` text items, Right PCET logo | `.college-name` is `div` everywhere; `.dept-title-text` has extra `fa-network-wired` icon; `.accreditation-item` has inline icons | Keep IT wording (`NBA Accredited`, `NAAC Accredited with 'A' Grade`, etc.) & Req #1 (`+1px` dept / `-1px` college in `it-style.css`); align ribbon structure & `h1` home semantics cleanly |
| `partials/header.php` (Nav Bar) | `.site-navigation` with `.mobile-quick-menu`, `#mobileNavDrawer` with `.mobile-drawer-header`, `.nav-list`, `.mobile-menu-toggle` | Driven dynamically by `$NAV_MENU` in `includes/config.php` (`Home` icon `span.nav-link-inner`) | Keep `$NAV_MENU` driven output; match AIML drawer & aria attributes; keep Req #3 bold (`700`) 1-row menu in `it-style.css` |
| `partials/spotlight.php` | Included at end of `header.php`; `main.js` injects `.ticker-control` button | Separate include called right after `header.php`; already single-row marquee | Keep Spotlight on every page (Req #2); remove duplicate `.spotlight-marquee` CSS from `it-style.css` (now in `main.css`) |
| `partials/page-banner.php` | `.page-header-banner` + `.breadcrumbs-nav` (`/` sep) + `h1.page-title` + `p.page-subtitle` | Matches structure (`it-style.css` applies Req #4: `0.75rem`, `gap: 6px`, `margin-bottom: 8px`) | Keep Req #4 in `it-style.css` |
| `partials/sidebar.php` | `<div class="sitemap-sidebar-card" id="department-links">` with `.card-header.bg-info...`, `<nav class="sitemap-accordion">`, `.department-resources` wrapping `Important Links` marquee & `Video Section` | Uses `<aside class="sitemap-sidebar-card">` (lacks `#department-links` ID!), nests `.sidebar-card` directly without `<div class="department-resources">`, has `.sidebar-header` | Add `id="department-links"`, wrap resource cards (`Video Section` + Home `NOTICES`) in `<div class="department-resources">`, match AIML sidebar header markup, keep Req #5 `--shadow-sidebar` |
| `partials/footer.php` | 4 cols: Col 1 `GET IN TOUCH` (address, phone, email + 5 `.footer-social-group` links), Col 2 `Important Links`, Col 3 `Quick Links`, Col 4 `LOCATION` (`170px` full-col map); `.footer-useful-links` row; `.footer-bottom-strip`; `.pccoe-quick-access-bar`; `#backToTop`; `#lightboxModal` | Col 1 had PCCOE logo & no social icons; Col 2/3 minimal links; `.footer-map-container.ratio.ratio-16x9` capped at `max-width: 240px`; no `.footer-useful-links` bar | Align Col 1 (`GET IN TOUCH`, IT address/email/phone + 5 social icons), Col 2/3 IT/institute links, Col 4 full-width `170px` map (keep `.ratio` helper or `height: 170px`), `.footer-useful-links` row, and legal bar |
| `includes/.htaccess`, `partials/.htaccess`, `includes/bootstrap.php` | From ENTC (`Require all denied`, `e()`, `current_page()`, sessions, CSRF) | Already implemented on IT (`20ecc8d`) | Preserve and mirror `_dev/.htaccess` (`Require all denied`) |
| `assets/js/main.js` | `submenu-button` independent toggles, `expand`/`collapseOthers`, `inert` background focus trap + Tab focus loop, `placeStrip()` moving `.top-strip` into drawer on `<=768px`, `.department-toggle` + `.department-resources` mobile relocation (`<=991.98px`), `.ticker-control` spotlight pause/manual button, `initImageFallbacks()` | Missing `submenu-button`, `inert`/focus trap, `placeStrip()`, `.department-toggle`/resource relocation, and `.ticker-control`; has extra `initTestimonialReadMore`, `initAccordionToolbars`, `initNoticeScroll`, `initWelcomePopup` | Port AIML's complete navigation, drawer, strip placement, department toggle, spotlight pause, and fallback handlers while preserving IT's `initTestimonialReadMore`, `initAccordionToolbars`, `initNoticeScroll`, and `initWelcomePopup` (and IT fallback branding) |
| `assets/css/it-style.css` | AIML uses compact `aiml-style.css` (`222` lines) | `626` lines; contains duplicates now in `main.css`/`elements.css` AND overrides `.content-card .content-card-header` (`margin: 0`) | Prune duplicate rules now in `main.css`/`elements.css`, remove conflicting `.content-card` / `.footer-map-container` overrides, add clean shared photo/poster aspect-ratio helpers (no `!important`) |

---

## 3. Analysis of `pccoe-aiml/pages_to_work_on/`

`pccoe-aiml/pages_to_work_on/` contains **38 legacy static HTML source files without file extensions** (organized into `about us/`, `academics/`, `industry-interaction/`, `people/`, `research/`, `student-corner/`, plus root `index`, `contact`, `sitemap`, `student-satisfaction-index`) using old Flowbite CSS, MDBootstrap 3.6, Font Awesome 5, and `imp-pccoe-style.css`. Soham used them purely as content snapshots during conversion to PHP + Elements and kept them as historical source artifacts.  
**IT check:** Verified `0` `pages_to_work_on` folders or extensionless legacy HTML snapshots exist in `E:\information-technology-main`.

---

## 4. 53-Page Completion & Parity Checklist (+ `404.php`)

**Pre-Fix Image Alignment Baseline (`check_img_alignment.mjs` across `375, 768, 1024, 1440px`):**
- Pages scanned: **`53`** (`212` visible page renders)
- Total mismatched image-row occurrences (>1px difference in `w` or `h`): **`34`** across **`9`** unique pages:
  - `placements.php`, `internships.php`, `center-of-excellence.php`, `index.php`, `itsa-event.php`, `patents-and-copyrights.php`, `publication.php`, `student-dev-welfare.php`, `books-published.php`.
- Additionally, multiple pages have `.content-card-body` double-padding wrapper (`52` pages), un-ratioed `.aiml-gallery-card` images (`19` pages, some collapsed inside accordions), or custom `row-cols` gaps.

| # | IT Page | AIML Counterpart / Type | Primary Elements Used | Parity & Alignment Status / Fix Needed |
| --- | --- | --- | --- | --- |
| 1 | `index.php` | `index.php` | `#04` Slider, `#13` Glance, `#14` Metrics, `#15` Testimonials, `#12` PDFs, `#16` Event Posters | Remove `.content-card-body` double-padding conflicts if needed; align Recent Events poster row (`309x200` vs `225x300`) & testimonial avatars via `.ratio` |
| 2 | `about.php` | `about-department.php` | `#08` Content Card, `#10` Table | Clean; standardize `.content-card` body structure |
| 3 | `vision-mission.php` | `about-department.php` | `#23` Outcome Cards | Clean; uses `.pccoe-outcome-card`; standardize card padding |
| 4 | `pso.php` | `about-department.php` | `#23` Outcome Cards (`PO`, `PSO`, `PEO`) | Clean; uses `.pccoe-outcome-card`; standardize card padding |
| 5 | `hod.php` | `hod-desk.php` | `#18` HOD Split Desk | Uses `.hod-profile-layout`; add `.ratio`/fixed portrait size matching AIML |
| 6 | `bos.php` | `board-of-studies.php` | `#10` Table, `#12` PDF Grid (`bos-mom-1..12.pdf`) | Clean; standardize card padding |
| 7 | `infrastructure.php` | `specialized-labs.php` | `#08` Content Card, `#10` Table, `#16` Lab Gallery (`11` imgs) | Wrap all 11 lab gallery photos in `.ratio.ratio-16x9` + `object-fit-cover` |
| 8 | `faculty-profile.php` | `faculty-profile.php` | `#27` Filters, `#11` Faculty Cards, `#09` Accordion, `#10` Table | Add uniform `faculty-avatar-img` face framing (`object-position: center 8%`) + remove raw inline layout quirks in JS table/accordion avatars |
| 9 | `admin-staff-profile.php` | `admin-staff-profile.php` | `#10` Staff Table | Clean (matches IT data without photos); standardize card padding |
| 10 | `b-tech-it.php` | Academics (IT-specific) | `#18` Coordinator Cards (`4` imgs), `#10` Tables, Bullet Lists | Enforce unified people photo wrap (`.profile-photo-wrap` / `.ratio`) |
| 11 | `m-tech-it.php` | PG Academics (IT-specific) | `#09` Accordions (`kalpataru-poster.pdf` missing), `#10` Tables, `#12` PDFs, `#16` Gallery (`8` imgs) | Wrap gallery photos in uniform `.ratio.ratio-4x3` / `object-fit-cover`; verify people photo wrap |
| 12 | `btechsyllabus.php` | `syllabus.php` | `#10` Table, `#12` PDF Grid (`27` items) | Clean `.pdf-card` grid; standardize card padding |
| 13 | `archives_syllabi.php` | `syllabus.php` | `#12` PDF Grid | Clean; standardize card padding |
| 14 | `acalender.php` | `academic-calendar.php` | `#12` PDF Grid | Clean; standardize card padding |
| 15 | `timetables.php` | Academics (`syllabus` pattern) | `#12` PDF Grid | Clean; standardize card padding |
| 16 | `pdc.php` | `specialized-labs.php` / Events | `#09` Accordion, `#16` Gallery (`2` imgs) | Wrap gallery images in uniform `.ratio.ratio-16x9` |
| 17 | `center-of-excellence.php` | `industry-associations.php` | `#21` / Partner Logo Grid (`3` logos) | **Fix mismatch:** logos render `[225..277] x [225..316]`; wrap in uniform `.ratio.ratio-16x9` + `object-fit-contain p-2 bg-white` |
| 18 | `dcoe.php` | `specialized-labs.php` | `#09` Accordion, `#16` Gallery (`1` img) | Wrap image cleanly in `.ratio.ratio-16x9` |
| 19 | `iot.php` | `specialized-labs.php` | `#16` Project Gallery (`4` imgs) | Wrap 4 project images in uniform `.ratio.ratio-4x3` + `object-fit-cover` |
| 20 | `workshops.php` | `advanced-computing-industry.php` | `#09` Accordions, `#16` Gallery (`3` imgs + PHP loop gallery) | Wrap all workshop photos in uniform `.ratio.ratio-4x3` + `object-fit-cover` |
| 21 | `research-coordinator-desk.php` | `research-and-innovation-coordinator.php` | `#18` Coordinator Split Desk | Unified `.profile-photo-wrap` sizing |
| 22 | `research_facilities.php` | `specialized-labs.php` | `#20` Responsive `<video controls>` | Already `.ratio.ratio-16x9` (`rd_vid.mp4` pending FileZilla upload) |
| 23 | `research-area-sigs.php` | `specialized-labs.php` | `#22` Facility Chips, `#18` Photo | Unified `.profile-photo-wrap` + chip styling |
| 24 | `publication.php` | `research-paper-publication.php` | `#09` Accordions, `#10` Tables, `#12` PDFs, `#16` Charts (`12` imgs) | **Fix mismatch:** charts render `[170..360]px` tall in `row-cols-md-2`; wrap in uniform `.ratio.ratio-4x3` + `object-fit-contain bg-white p-2` |
| 25 | `patents-and-copyrights.php` | `intellectual-property-rights.php` | `#09` Accordions, `#10` Tables, `#12` PDFs, `#16` Gallery (`16` imgs) | **Fix mismatch:** patent displays render `208..232px` tall; wrap in uniform `.ratio.ratio-4x3` + `object-fit-contain bg-white p-2` |
| 26 | `books-published.php` | `book-publication.php` | `#10` Tables, `#16` Book Covers (`6` imgs) | **Fix mismatch (`1024px`):** `h=[285, 336]`; wrap book covers in `.ratio` (`3/4`) + `object-fit-contain bg-light p-2` |
| 27 | `consultancy-work.php` | `consultancy-sponsored-projects.php` | `#10` Table | Clean; standardize card padding |
| 28 | `workshops-conferences.php` | `research-funding.php` | `#10` Table | Clean; standardize card padding |
| 29 | `research-grants-publications.php` | `research-funding.php` | `#10` Tables | Clean; standardize card padding |
| 30 | `student-dev-welfare.php` | `student-development-and-welfare.php` | `#09` Accordions, `#10` Table, `#16` Gallery (`17` imgs) | **Fix mismatch:** `w=[180,277] h=[139,277]`; unify coordinator photos (`.profile-photo-wrap`) & gallery cards (`.ratio.ratio-4x3`) |
| 31 | `activities.php` | `student-activities.php` | `#09` Accordions, `#16` Galleries (`72` imgs!) | Standardize accordion galleries in uniform `.ratio.ratio-4x3` + `object-fit-cover` |
| 32 | `stud-activities.php` | `student-activities.php` | `#09` Accordions, `#16` Gallery (`4` imgs) | Wrap gallery photos in uniform `.ratio.ratio-4x3` + `object-fit-cover` |
| 33 | `stud-achievements.php` | `student-achievement.php` | `#09` Accordions, `#10` Tables, `#16` Gallery (`22` imgs) | Wrap achievement photos/posters cleanly in uniform `.ratio` containers |
| 34 | `higher-studies.php` | `student-development-and-welfare.php` | `#10` Tables, `#16` Posters (`2` imgs) | Wrap posters in uniform `.ratio.ratio-4x3` + `object-fit-contain bg-white p-2` |
| 35 | `higher-study-cell-events.php` | `student-activities.php` | `#09` Accordions, `#16` Posters (`3` imgs) | Wrap event posters in uniform `.ratio.ratio-4x3` + `object-fit-contain bg-white p-2` |
| 36 | `entrepreneurship-activities.php` | `abhyudaya-e-cell.php` | `#10` Table, `#16` Carousel/Gallery (`9` imgs) | Ensure carousel + gallery images share uniform `.ratio.ratio-16x9` / `4x3` containers |
| 37 | `nss-and-isr.php` | `student-activities.php` | `#28` Carousel (`1` slide) / Gallery | Wrap carousel slide in `.ratio.ratio-16x9` |
| 38 | `itsa.php` | `aimsa.php` | `#22` Club / Event Highlights (`5` logos) | Ensure uniform logo sizing |
| 39 | `itsa-event.php` | `aimsa.php` | `#09` Accordions, `#16` Gallery (`6` imgs) | **Fix mismatch:** `h=[120, 195]`; unify club logo grid & gallery images via `.ratio.ratio-16x9` + `object-fit-contain p-2` |
| 40 | `professional-chapters.php` | `ieee-cs-chapter.php` | `#22` / Logo Row (`3` logos) | Enforce uniform `.ratio.ratio-16x9` + `object-fit-contain p-2` on all chapter logos |
| 41 | `codechef-core-team.php` | `geeksforgeeks-campus-body.php` | `#11` / Team Profile Card (`1` img) | Unified `.profile-photo-wrap` (`object-fit-cover` + top face alignment) |
| 42 | `gdgc-core-team.php` | `geeksforgeeks-campus-body.php` | `#11` / Team Profile Card (`1` img) | Unified `.profile-photo-wrap` |
| 43 | `ieee-core-team.php` | `ieee-cs-chapter.php` | `#11` / Team Profile Card (`1` img) | Unified `.profile-photo-wrap` |
| 44 | `mlsc-core-team.php` | `aaai-student-chapter.php` | `#11` / Team Profile Cards (`2` imgs) | Unified `.profile-photo-wrap` |
| 45 | `placements.php` | `placement.php` | `#18` Coordinator, `#21` Recruiter Wall, `#14` Metrics, `#16` Offers & Graphs (`6` imgs + `14` logos) | **Worst mismatch (`w=[76..195] h=[28..76]`):** wrap recruiter logos in fixed uniform `.ratio.ratio-16x9` + `object-fit-contain p-2`, unify offer cards & placement graph styling with AIML `placement.php` |
| 46 | `internships.php` | `internships.php` | `#16` Posters, `#14` Metrics, `#10` Table, `#12` PDF, `#21` Recruiters (`11` logos) | **Fix mismatch:** `h=[213, 360]` on posters + `w=[76..195] h=[28..76]` on logos; wrap posters & logos in uniform `.ratio` containers |
| 47 | `training.php` | `industry-training.php` | `#09` Accordions, `#16` Gallery (`1` img) | Wrap image cleanly in `.ratio` |
| 48 | `mou.php` | `industry-associations.php` | `#16` Collage (`1` img) | Wrap collage cleanly in `.ratio.ratio-16x9` / `object-fit-contain` |
| 49 | `alumini.php` | `internships.php` / Events | `#20` Videos, `#16` Posters (`2` imgs) | Wrap both posters in uniform `.ratio.ratio-4x3` + `object-fit-contain` |
| 50 | `library.php` | `specialized-labs.php` | `#08` Content Card, Bullet List | Clean; standardize card padding |
| 51 | `notices.php` | `index.php` Notices | `#08` Content Card, List | Clean; standardize card padding |
| 52 | `stud_satisfaction.php` | `student-satisfaction-index.php` | `#10` Table (`ssi-table` pattern option) | Clean; standardize card padding |
| 53 | `contact.php` | `contact.php` | `#26` Contact List, `#33` CSRF PHP Form | Match AIML `contact.php` card header & `.pccoe-contact-list` styling; retain IT `Pccoeitdept@gmail.com` & working CSRF handler |
| — | `404.php` | `pccoe-entc/404.php` | `#08` Content Card | Styled HTTP 404 page; keep `.content-card` consistent |

---

## 5. Unwanted Files & Dev-Only Isolation Inventory (Pre-Deletion)

1. **Unreferenced Media Files (Verified across rendered HTML of all `54` `.php` pages, `assets/js/`, `data/`, `assets/css/`, `sitemap.xml`, `.htaccess`, and `_redirects`):**
   - **Total disk media (`assets/images`, `assets/pdf`, `assets/videos`):** `511` files (`233.88 MB`: `402` images `52.08 MB`, `108` PDFs `170.62 MB`, `2` videos `11.18 MB`; `README.md` excluded).
   - **Actively rendered/used in HTML/JS/data/CSS:** `474` files (note: `bos.php` dynamically links `assets/pdf/bos-mom-1.pdf` through `bos-mom-12.pdf`, `26.4 MB` — actively used).
   - **Redirect targets only in `.htaccess` / `_redirects` (DO NOT DELETE — Rule: *"Never delete a redirect target"*):** `35` files (`4.79 MB`: `23` in `common`, `6` in `undated`, `3` in `2026-27`, `1` in `2026`, `1` in `2025`, `1` in `2024`).
   - **Unreferenced anywhere (`0` references in PHP, JS, data, CSS, sitemap, `.htaccess`, `_redirects`) — Safe to Delete in Phase 5 (`2` files, `2.26 MB`):**
     - `assets/pdf/one-week-international-fdp.pdf` — `459,120 B` (`0.44 MB`)
     - `assets/pdf/remte-mte-dsy-schedule.pdf` — `1,905,748 B` (`1.82 MB`)
   - *(Why naive scans report ~64 files / ~46 MB: `bos-mom-1..12.pdf` (`12` PDFs = `26.4 MB`) use a PHP `for` loop in `bos.php`, `%20`/loop filenames in PHP pages were missed, and `35` images are active `.htaccess`/`_redirects` targets.)*

2. **Dead CSS / JS / Partials Leftovers:**
   - `assets/css/style.css` and `assets/js/site-components.js` are already absent.
   - `assets/css/it-style.css` contains duplicated rules from older `main.css` (`spotlight-marquee`) and conflicting `.content-card .content-card-header` overrides to remove in Phase 2.
   - No `pages_to_work_on` directories or extensionless legacy HTML pages exist in IT.

3. **Development-Only Files to Move to `_dev/` (with `_dev/.htaccess` = `Require all denied`):**
   - `elements/` (`HOW_TO_USE.md`, `CODE_REGULATIONS.md`, `index.html`, `common/`, `aiml-new/`, `entc-new/`, `mca-new/`, `css/`)
   - `CODING_STANDARDS.md`
   - `build.py` (update root path inside `build.py` after moving to `_dev/build.py`)
   - `DOCS/` (`README.md`, `ELEMENTS_MIGRATION.md`, `IT_Department_Website_Handover.pdf`)
   - `README.md` (repo root README)
   - `_dev/AIML_PARITY_AUDIT.md` (this audit)
   - **Stay at root:** `.git/`, `.gitignore`, `.htaccess`, `_redirects`, `robots.txt`, `sitemap.xml`, `404.php`, `53` `.php` pages, `includes/`, `partials/`, `data/`, `assets/`.
