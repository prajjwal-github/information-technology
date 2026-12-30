# Elements & Coding Standards Migration Plan — PCCOE Information Technology

**Branch:** `elements-standards` (created from `main` at `73ba0fffadd6c1ec473588c421156b2e3362d6e1`, rollback tag `before-elements-standards`)  
**Reference Library:** `CODING_STANDARDS.md`, `elements/HOW_TO_USE.md`, `elements/CODE_REGULATIONS.md`, `elements/common/` (`#01`–`#36`)  
**Layered CSS Architecture:** `assets/vendor/bootstrap/css/bootstrap.min.css` (5.3.3 local) → `assets/css/main.css` (byte-identical) → `assets/css/elements.css` (byte-identical) → `assets/css/it-style.css` (IT-only scoped overrides & styles).

> **Common Shell on All 53 Pages:** `#01` Top Strip, `#02` Brand Header, `#03` Sticky Navbar, `#05` Spotlight Ticker, `#07` Portal Navigation Sidebar, `#17` Master Footer & Quick-Access Bar (+ `#06` Page Header Banner on all `52` inner pages, and shared `#lightboxModal` `#16`/`#34` in `partials/footer.php`).

---

## Page Inventory & Element Mapping Table (`53` Pages)

| # | Page File | Batch | Page Type | Elements Used (`#01`–`#36`) | Status |
|---|---|---|---|---|---|
| 1 | `index.php` | Batch 1 | Home Page (Hero, Metrics, Overview, Testimonials, Events) | `#01, #02, #03, #04, #05, #07, #08, #12, #13, #14, #15, #16, #17, #20, #22, #29, #31, #34` (+ `mca-new` `#02` notice feed) | Done |
| 2 | `notices.php` | Batch 1 | Notices & Announcements Archive | `#01, #02, #03, #05, #06, #07, #08, #12, #17, #25, #29` (+ `mca-new` `#02` notice feed) | Done |
| 3 | `about.php` | Batch 2 | Department Overview & Establishment Table | `#01, #02, #03, #05, #06, #07, #08, #10, #17, #24, #29` | Pending |
| 4 | `vision-mission.php` | Batch 2 | Vision & Mission Statements | `#01, #02, #03, #05, #06, #07, #08, #17, #23, #29, #35` | Pending |
| 5 | `hod.php` | Batch 2 | Head of Department Desk | `#01, #02, #03, #05, #06, #07, #08, #17, #18, #29, #32` | Pending |
| 6 | `pso.php` | Batch 2 | PEOs, POs & PSOs | `#01, #02, #03, #05, #06, #07, #08, #17, #23, #29` | Pending |
| 7 | `bos.php` | Batch 2 | Board of Studies Composition & Minutes | `#01, #02, #03, #05, #06, #07, #08, #10, #12, #17, #25, #29, #32` | Pending |
| 8 | `faculty-profile.php` | Batch 3 | Interactive Faculty Directory (25 records, 3 views) | `#01, #02, #03, #05, #06, #07, #08, #09, #10, #11, #14, #17, #25, #27, #29, #31` | Pending |
| 9 | `admin-staff-profile.php` | Batch 3 | Admin & Lab Support Staff Directory (9 records) | `#01, #02, #03, #05, #06, #07, #08, #10, #17, #25, #27, #29` | Pending |
| 10 | `b-tech-it.php` | Batch 4 | B.Tech Program & Academic Coordinators | `#01, #02, #03, #05, #06, #07, #08, #10, #11, #17, #24, #29` | Pending |
| 11 | `m-tech-it.php` | Batch 4 | M.Tech (AI & DS) Program, Coordinators, Placements & Activities | `#01, #02, #03, #05, #06, #07, #08, #09, #10, #11, #12, #16, #17, #21, #24, #29, #34` | Pending |
| 12 | `btechsyllabus.php` | Batch 4 | Autonomous Syllabus & Credit Links | `#01, #02, #03, #05, #06, #07, #08, #10, #12, #17, #25, #29` | Pending |
| 13 | `archives_syllabi.php` | Batch 4 | Previous Years Syllabi Archive | `#01, #02, #03, #05, #06, #07, #08, #12, #17, #25, #29` | Pending |
| 14 | `timetables.php` | Batch 4 | Academic Timetables (PDF Archive) | `#01, #02, #03, #05, #06, #07, #08, #12, #17, #25, #29` | Pending |
| 15 | `acalender.php` | Batch 4 | Academic Calendar (PDF Downloads) | `#01, #02, #03, #05, #06, #07, #08, #12, #17, #25, #29` | Pending |
| 16 | `research-coordinator-desk.php` | Batch 5 | Research Coordinator Profile & Message | `#01, #02, #03, #05, #06, #07, #08, #17, #18, #29` | Pending |
| 17 | `research-area-sigs.php` | Batch 5 | Special Interest Groups (SIGs) & Coordinator | `#01, #02, #03, #05, #06, #07, #08, #17, #18, #22, #29` | Pending |
| 18 | `patents-and-copyrights.php` | Batch 5 | IPR, Patents & Copyrights (Stats, Gallery & Tables) | `#01, #02, #03, #05, #06, #07, #08, #09, #10, #12, #14, #16, #17, #29, #34` | Pending |
| 19 | `publication.php` | Batch 5 | Research Publications (Metrics, Charts & Accordions) | `#01, #02, #03, #05, #06, #07, #08, #09, #10, #12, #16, #17, #29, #30, #34` | Pending |
| 20 | `research-grants-publications.php` | Batch 5 | Funded Research Grants | `#01, #02, #03, #05, #06, #07, #08, #10, #17, #25, #29` | Pending |
| 21 | `books-published.php` | Batch 5 | Faculty Authored Books & Book Chapters | `#01, #02, #03, #05, #06, #07, #08, #10, #16, #17, #29, #34` (+ `mca-new` `#01` book card) | Pending |
| 22 | `workshops-conferences.php` | Batch 5 | Faculty Workshops & Conferences Summary | `#01, #02, #03, #05, #06, #07, #08, #10, #17, #25, #29` | Pending |
| 23 | `entrepreneurship-activities.php` | Batch 5 | Innovation & Entrepreneurship Startups & Carousel | `#01, #02, #03, #05, #06, #07, #08, #10, #16, #17, #28, #29, #34` | Pending |
| 24 | `consultancy-work.php` | Batch 5 | Industry Consultancy Projects | `#01, #02, #03, #05, #06, #07, #08, #10, #17, #25, #29` | Pending |
| 25 | `center-of-excellence.php` | Batch 5 | Center of Excellence Hub (Blockchain, DevOps, IoT) | `#01, #02, #03, #05, #06, #07, #08, #13, #17, #22, #29, #31` | Pending |
| 26 | `dcoe.php` | Batch 5 | DevOps Center of Excellence (DCOE) | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #24, #29, #34` | Pending |
| 27 | `iot.php` | Batch 5 | IoT Lab, Projects & Competition Results | `#01, #02, #03, #05, #06, #07, #08, #16, #17, #22, #29, #34` | Pending |
| 28 | `infrastructure.php` | Batch 5 | Departmental Laboratories, Classrooms & Hardware | `#01, #02, #03, #05, #06, #07, #08, #10, #16, #17, #22, #29, #34` | Pending |
| 29 | `research_facilities.php` | Batch 5 | R&D Facility & Embedded Video Showcase | `#01, #02, #03, #05, #06, #07, #08, #17, #20, #29, #31` | Pending |
| 30 | `library.php` | Batch 5 | Department Library Rules & E-Resources | `#01, #02, #03, #05, #06, #07, #08, #17, #22, #24, #29, #35` | Pending |
| 31 | `professional-chapters.php` | Batch 6 | Professional Body Student Chapters (IEEE, MLSC, GDGC) | `#01, #02, #03, #05, #06, #07, #08, #13, #17, #22, #29, #31` | Pending |
| 32 | `student-dev-welfare.php` | Batch 6 | SDW Cells, Team, Initiatives & Best Outgoing Awards | `#01, #02, #03, #05, #06, #07, #08, #09, #10, #11, #16, #17, #22, #29, #34` | Pending |
| 33 | `stud_satisfaction.php` | Batch 6 | Student Satisfaction Index (Table + Chart.js Canvas) | `#01, #02, #03, #05, #06, #07, #08, #10, #17, #25, #29` | Pending |
| 34 | `stud-achievements.php` | Batch 6 | Student Achievements (Carousel, Accordions, Tables & Gallery) | `#01, #02, #03, #05, #06, #07, #08, #09, #10, #16, #17, #25, #28, #29, #34` | Pending |
| 35 | `pdc.php` | Batch 6 | Events Conducted Under PDC / IIC | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #29, #34` | Pending |
| 36 | `itsa.php` | Batch 6 | IT Student Association & Chapters Hub | `#01, #02, #03, #05, #06, #07, #08, #13, #17, #22, #29, #31` | Pending |
| 37 | `itsa-event.php` | Batch 6 | ITSA Coordinators, Core Team & Event Reports | `#01, #02, #03, #05, #06, #07, #08, #09, #11, #12, #16, #17, #29, #34` | Pending |
| 38 | `codechef-core-team.php` | Batch 6 | CodeChef Chapter Core Team & Events | `#01, #02, #03, #05, #06, #07, #08, #11, #16, #17, #29, #34` | Pending |
| 39 | `gdgc-core-team.php` | Batch 6 | GDGC Core Team & Chapter Events | `#01, #02, #03, #05, #06, #07, #08, #11, #16, #17, #29, #34` | Pending |
| 40 | `ieee-core-team.php` | Batch 6 | IEEE Core Team & Chapter Events | `#01, #02, #03, #05, #06, #07, #08, #11, #16, #17, #29, #34` | Pending |
| 41 | `mlsc-core-team.php` | Batch 6 | MLSC Core Team & Chapter Events | `#01, #02, #03, #05, #06, #07, #08, #11, #16, #17, #29, #34` | Pending |
| 42 | `nss-and-isr.php` | Batch 6 | NSS & Institutional Social Responsibility | `#01, #02, #03, #05, #06, #07, #08, #17, #24, #28, #29, #34` | Pending |
| 43 | `higher-studies.php` | Batch 6 | Higher Studies Cell Features, Events & Student Records | `#01, #02, #03, #05, #06, #07, #08, #10, #16, #17, #24, #29, #34` | Pending |
| 44 | `higher-study-cell-events.php` | Batch 6 | Higher Study Cell Event Reports | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #29, #34` | Pending |
| 45 | `stud-activities.php` | Batch 6 | Student Activities Archive | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #29, #34` | Pending |
| 46 | `placements.php` | Batch 7 | Placements, III Coordinator, Graphs & Recruiters | `#01, #02, #03, #05, #06, #07, #08, #12, #16, #17, #18, #21, #29, #34` | Pending |
| 47 | `internships.php` | Batch 7 | Student Internships, Recruiters & Placement Report PDFs | `#01, #02, #03, #05, #06, #07, #08, #10, #12, #16, #17, #21, #29, #34` | Pending |
| 48 | `alumini.php` | Batch 7 | Alumni Association, Felicitation, Feedback Videos & Profiles | `#01, #02, #03, #05, #06, #07, #08, #16, #17, #20, #29, #30, #31, #34` | Pending |
| 49 | `training.php` | Batch 7 | Industrial Visits & Training Programs | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #29, #34` | Pending |
| 50 | `mou.php` | Batch 7 | Memoranda of Understanding (MoUs) | `#01, #02, #03, #05, #06, #07, #08, #16, #17, #24, #29, #34` | Pending |
| 51 | `activities.php` | Batch 7 | Department Activities & FDPs (Accordions + Galleries) | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #29, #34` | Pending |
| 52 | `workshops.php` | Batch 7 | Department Workshops (Accordions + Galleries) | `#01, #02, #03, #05, #06, #07, #08, #09, #16, #17, #29, #34` | Pending |
| 53 | `contact.php` | Batch 7 | Contact Form & Department Contact Channels | `#01, #02, #03, #05, #06, #07, #08, #17, #26, #29, #33` | Pending |

---

## Aspect Ratios Probed for Videos & Iframes (`STEP 2`)

| File / Location | Tag | Source / Embed | Probed Dimensions | Aspect Ratio Wrapper |
|---|---|---|---|---|
| `partials/sidebar.php` / `index.php` (Video Section) | `<iframe>` | `https://www.youtube.com/embed/vz3CXNBfAaY` | `200 x 113` (oEmbed `16:9`) | `.ratio.ratio-16x9` |
| `partials/footer.php` (Campus Map) | `<iframe>` | Google Maps PCCOE Nigdi Pune Embed | Widescreen map box | `.ratio.ratio-16x9` |
| `research_facilities.php` (R&D Video) | `<iframe>` | `https://it.pccoepune.com/assets/videos/rd_vid.mp4` | `1920 x 1080` (`16:9`) | `.ratio.ratio-16x9` |
| `alumini.php` (`feedback1.mp4`) | `<video>` | `assets/videos/undated/feedback1.mp4` | `640 x 352` rotated 90° (`352 x 640` portrait) | `.ratio.ratio-4x3` (with `object-fit-contain` on dark surface so zero vertical clipping & standard Bootstrap `.ratio`) |
| `alumini.php` (`feedback2.mp4`) | `<video>` | `assets/videos/undated/feedback2.mp4` | `352 x 640` portrait | `.ratio.ratio-4x3` (with `object-fit-contain` on dark surface so zero vertical clipping & standard Bootstrap `.ratio`) |
