# Department Media Folder Rules (Images & Videos)

All department images and videos are stored locally under `assets/images/` and `assets/videos/` (except the external research tour video `https://it.pccoepune.com/assets/videos/rd_vid.mp4` on `research_facilities.php`).

## Year-Wise Structure

Every image lives inside one of three buckets, followed by the page/section folder name:

- **`assets/images/<year>/<section>/<file>`** — Dated events, batches, and publications:
  - Calendar year folders by default (for example `2026/`, `2025/`, `2024/`, `2023/`, `2022/`, `2021/`).
  - Academic year folders (`2021-22/`, `2023-24/`, `2024-25/`, `2025-26/`, `2026-27/`) only when the sole evidence is an academic year (for example batch photos or academic-year PTM albums).
- **`assets/images/common/<section>/<file>`** — Permanent assets not tied to any single year: department/college logos, favicons, apple touch icons, HoD/faculty/staff portraits, company recruiter logos, laboratory/classroom infrastructure photos, club logos, Centre of Excellence badges, MoU collages, and testimonial portraits.
- **`assets/images/undated/<section>/<file>`** — Event or achievement images where no calendar/academic year could be verified from page text, filenames, data records, section headings, or image EXIF metadata.
- **`assets/videos/<bucket>/<file>`** — Local MP4 video clips follow the same `<year>/`, `common/`, or `undated/` grouping.

## How to Add a New Image or Video

1. **Name the file clearly:** Use lowercase letters, numbers, and single hyphens (`-`) only—no spaces, underscores, or capitals (for example `ai-workshop-01.webp`). Number sequences with two digits (`-01`, `-02`). Keep the original extension.
2. **Choose the right folder:** Put event photos in `assets/images/<year>/<section>/` (or `assets/images/common/<section>/` for permanent staff/facility/logo photos). Put MP4 videos under 100 MB in `assets/videos/<year>/`.
3. **Add the markup cleanly:** Reference the exact path in the `.php` page or `data/faculty-data.js` with accurate `alt` text taken from the page content (use `loading="lazy"` on below-the-fold images).
4. **Preserve old URLs when replacing/renaming:** If you move or rename an already-published image, add a 1-hop `301` redirect rule from the old path to the final path in `.htaccess` (and mirror it in `_redirects`).
5. **Keep media files untouched:** Never exceed GitHub's `100 MB` file limit (host oversized videos on YouTube instead).
