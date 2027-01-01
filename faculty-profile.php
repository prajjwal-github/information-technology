<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Faculty Profile | PCCOE Information Technology';
$pageDescription = 'Faculty Profile - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Faculty Profile, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Faculty Profile';
$breadcrumbs = ['People', 'Faculty Profile'];
$sidebarSection = 'people';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="People Directory Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <!-- #08 Faculty Directory Main Card -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users" aria-hidden="true"></i> Faculty &amp; Staff At IT Department
            </h2>
          </div>
          <div class="content-card-body">

            <!-- #27 Directory Search & Filter Pill Toolbar -->
            <div class="faculty-toolbar-card">
              <div class="faculty-search-row">
                <div class="faculty-search-box">
                  <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                  <input aria-label="Filter by name or specialization" class="faculty-search-input" id="myinput" placeholder="Filter by name or specialization..." type="search">
                  <button aria-label="Clear search" class="faculty-search-clear d-none" id="clearFacultySearch" type="button">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                  </button>
                </div>
              </div>

              <div class="faculty-filter-groups">
                <div class="filter-group-row">
                  <span class="filter-group-label">Designation:</span>
                  <div class="filter-pill-wrap" id="categoryFilterWrap" role="group" aria-label="Filter faculty by designation">
                    <button type="button" class="filter-pill active" data-category="all">
                      All
                    </button>
                    <button type="button" class="filter-pill" data-category="leadership">
                      Professors &amp; Deans
                    </button>
                    <button type="button" class="filter-pill" data-category="associate">
                      Associate Professors
                    </button>
                    <button type="button" class="filter-pill" data-category="assistant">
                      Assistant Professors
                    </button>
                    <button type="button" class="filter-pill" data-category="adjunct">
                      Visiting / Industry
                    </button>
                  </div>
                  <button class="reset-filters-btn d-none ms-auto" id="resetFiltersBtn" type="button">
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset
                  </button>
                </div>
              </div>
            </div>

            <!-- Empty State -->
            <p id="facultyEmpty" class="text-danger my-5 text-center fw-bold d-none">
              <i class="fa-solid fa-circle-exclamation me-2" aria-hidden="true"></i> No matching faculty profiles found.
            </p>

            <!-- GRID VIEW (#11) -->
            <div class="row row-cols-1 row-cols-md-2 g-3" id="facultyCardsGrid"></div>

          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php
$dataJsSrc = 'data/faculty-data.js?v=' . rawurlencode(ASSET_VERSION);
$extraFooterScripts = '  <script src="' . e($dataJsSrc) . '"></script>' . "\n" . <<<'HTML'
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const data = typeof IT_FACULTY_DATA !== 'undefined' ? IT_FACULTY_DATA : [];
    const gridContainer = document.getElementById('facultyCardsGrid');
    const emptyAlert = document.getElementById('facultyEmpty');
    const searchInput = document.getElementById('myinput');
    const clearSearchBtn = document.getElementById('clearFacultySearch');
    const categoryPills = document.querySelectorAll('#categoryFilterWrap .filter-pill');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');

    let activeCategory = 'all';
    let searchText = '';

    function matchesCategoryFilter(item, cat) {
      if (cat === 'all') return true;
      if (cat === 'associate') {
        return item.category === 'associate' || /associate\s+professor/i.test(item.designation || '');
      }
      if (cat === 'assistant') {
        return item.category === 'assistant' || /assistant\s+professor/i.test(item.designation || '');
      }
      if (cat === 'adjunct') {
        return item.category === 'adjunct';
      }
      return item.category === cat;
    }

    function esc(str) {
      return String(str || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    function renderGrid(list) {
      gridContainer.innerHTML = '';
      list.forEach(f => {
        const col = document.createElement('div');
        col.className = 'col';
        const tags = (f.aoi || '').split(',').map(s => s.trim()).filter(Boolean).slice(0, 4)
          .map(t => `<span class="faculty-domain-tag">${esc(t)}</span>`).join('');
        const actionLinks = [
          f.personalWebsite ? `<a href="${esc(f.personalWebsite)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Personal Website" aria-label="Personal Website"><i class="fa-solid fa-globe" aria-hidden="true"></i></a>` : '',
          f.googleScholar ? `<a href="${esc(f.googleScholar)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Google Scholar" aria-label="Google Scholar Profile"><i class="fa-brands fa-google-scholar" aria-hidden="true"></i></a>` : '',
          f.scopus ? `<a href="${esc(f.scopus)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Scopus Profile" aria-label="Scopus Profile"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></a>` : '',
          f.scopus2 ? `<a href="${esc(f.scopus2)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Scopus Profile 2" aria-label="Scopus Profile 2"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></a>` : '',
          f.webOfScience ? `<a href="${esc(f.webOfScience)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Web of Science Profile" aria-label="Web of Science Profile"><i class="fa-solid fa-book-open" aria-hidden="true"></i></a>` : '',
          f.orcid ? `<a href="${esc(f.orcid)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="ORCiD" aria-label="ORCiD"><i class="fa-brands fa-orcid" aria-hidden="true"></i></a>` : '',
          f.publons ? `<a href="${esc(f.publons)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Publons" aria-label="Publons"><i class="fa-solid fa-award" aria-hidden="true"></i></a>` : '',
          f.youtube ? `<a href="${esc(f.youtube)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="YouTube Channel" aria-label="YouTube Channel"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>` : ''
        ].filter(Boolean).join('');
        col.innerHTML = `
          <article class="faculty-card h-100 shadow-sm">
            <div class="faculty-avatar-box">
              <img src="${esc(f.image)}" alt="${esc(f.name)}" class="faculty-avatar-img" width="142" height="142" loading="lazy" decoding="async">
            </div>
            <h3 class="faculty-card-name">${esc(f.name)}</h3>
            ${f.designation ? `<div class="faculty-card-desig">${esc(f.designation)}</div>` : ''}
            ${f.company ? `<div class="faculty-card-qual">${esc(f.company)}</div>` : ''}
            ${f.qualification ? `<div class="faculty-card-qual">${esc(f.qualification)}</div>` : ''}
            ${f.experience ? `<div class="faculty-card-exp"><i class="fa-solid fa-clock" aria-hidden="true"></i> ${esc(f.experience)}</div>` : ''}
            ${tags ? `<div class="faculty-card-domains">${tags}</div>` : ''}
            ${f.email ? `<div class="w-100 text-center mb-2"><a href="mailto:${esc(f.email)}" class="text-navy fw-semibold small text-break"><i class="fa-solid fa-envelope me-1" aria-hidden="true"></i>${esc(f.email)}</a></div>` : ''}
            ${f.phone ? `<div class="w-100 text-center mb-2"><a href="tel:${esc(f.phone.replace(/[^+\d]/g, ''))}" class="text-navy fw-semibold small"><i class="fa-solid fa-phone me-1" aria-hidden="true"></i>${esc(f.phone)}</a></div>` : ''}
            ${actionLinks ? `<div class="faculty-card-actions">${actionLinks}</div>` : ''}
          </article>`;
        gridContainer.appendChild(col);
      });
    }

    function applyFilter() {
      const filtered = data.filter(item => {
        const matchesCategory = matchesCategoryFilter(item, activeCategory);
        const hay = `${item.title} ${item.name} ${item.designation} ${item.company || ''} ${item.aoi} ${item.qualification} ${item.email} ${item.phone || ''}`.toLowerCase();
        return matchesCategory && (!searchText || hay.includes(searchText));
      });
      if (filtered.length === 0) {
        emptyAlert.classList.remove('d-none');
        gridContainer.classList.add('d-none');
      } else {
        emptyAlert.classList.add('d-none');
        gridContainer.classList.remove('d-none');
      }
      resetFiltersBtn.classList.toggle('d-none', activeCategory === 'all' && searchText === '');
      renderGrid(filtered);
    }

    categoryPills.forEach(pill => {
      pill.addEventListener('click', () => {
        categoryPills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        activeCategory = pill.dataset.category || 'all';
        applyFilter();
      });
    });

    searchInput.addEventListener('input', () => {
      searchText = searchInput.value.toLowerCase().trim();
      clearSearchBtn.classList.toggle('d-none', !searchText);
      applyFilter();
    });

    clearSearchBtn.addEventListener('click', () => {
      searchInput.value = '';
      searchText = '';
      clearSearchBtn.classList.add('d-none');
      applyFilter();
    });

    resetFiltersBtn.addEventListener('click', () => {
      searchInput.value = '';
      searchText = '';
      clearSearchBtn.classList.add('d-none');
      activeCategory = 'all';
      categoryPills.forEach(p => p.classList.toggle('active', p.dataset.category === 'all'));
      applyFilter();
    });

    applyFilter();
  });
  </script>
HTML;

include __DIR__ . '/partials/footer.php';
?>
