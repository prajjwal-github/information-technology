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

        <!-- #14 Impact Summary Metric Cards (computed from IT_FACULTY_DATA) -->
        <div class="row row-cols-2 row-cols-md-4 g-3">
          <div class="col">
            <div class="metric-card h-100">
              <div class="metric-icon-box"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
              <div>
                <div class="metric-number-wrap"><span class="metric-number" id="statAllCount">25</span></div>
                <div class="metric-label">Total Faculty</div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="metric-card accent-gold h-100">
              <div class="metric-icon-box"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></div>
              <div>
                <div class="metric-number-wrap"><span class="metric-number" id="statPhdCount">10</span></div>
                <div class="metric-label">Ph.D. Faculty</div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="metric-card accent-sky h-100">
              <div class="metric-icon-box"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></div>
              <div>
                <div class="metric-number-wrap"><span class="metric-number" id="statLeadCount">5</span></div>
                <div class="metric-label">Leadership &amp; Deans</div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="metric-card accent-cyan h-100">
              <div class="metric-icon-box"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></div>
              <div>
                <div class="metric-number-wrap"><span class="metric-number" id="statAssistCount">20</span></div>
                <div class="metric-label">Assistant Professors</div>
              </div>
            </div>
          </div>
        </div>

        <!-- #08 Faculty Directory Main Card -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users" aria-hidden="true"></i> Faculty &amp; Staff At IT Department
            </h2>
            <span class="pccoe-pill-tag">Showing <span id="visibleCount">25</span> of <span id="totalCount">25</span></span>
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
                      All <span class="pill-count" id="pillAllCount">25</span>
                    </button>
                    <button type="button" class="filter-pill" data-category="leadership">
                      Professors &amp; Deans <span class="pill-count" id="pillLeadCount">5</span>
                    </button>
                    <button type="button" class="filter-pill" data-category="associate">
                      Associate Professors <span class="pill-count" id="pillAssocCount">2</span>
                    </button>
                    <button type="button" class="filter-pill" data-category="assistant">
                      Assistant Professors <span class="pill-count" id="pillAssistCount">20</span>
                    </button>
                    <button type="button" class="filter-pill" data-category="adjunct">
                      Visiting / Industry <span class="pill-count" id="pillAdjunctCount">1</span>
                    </button>
                  </div>
                </div>
              </div>

              <div class="faculty-results-bar mb-0 mt-3 pt-3 border-top">
                <div class="d-flex flex-wrap align-items-center gap-2">
                  <div aria-label="View Switcher" class="btn-group btn-group-sm" role="group">
                    <button class="btn btn-outline-primary active" id="btnAccordionView" title="Accordion View" type="button">
                      <i class="fa-solid fa-bars-staggered" aria-hidden="true"></i> Accordion
                    </button>
                    <button class="btn btn-outline-primary" id="btnGridView" title="Grid View" type="button">
                      <i class="fa-solid fa-grip" aria-hidden="true"></i> Grid
                    </button>
                    <button class="btn btn-outline-primary" id="btnTableView" title="Table View" type="button">
                      <i class="fa-solid fa-table-list" aria-hidden="true"></i> Table
                    </button>
                  </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <button class="btn btn-link btn-sm text-decoration-none p-0 text-primary fw-semibold" id="expandAllBtn" type="button">
                    <i class="fa-solid fa-angles-down" aria-hidden="true"></i> Expand
                  </button>
                  <button class="btn btn-link btn-sm text-decoration-none p-0 text-primary fw-semibold" id="collapseAllBtn" type="button">
                    <i class="fa-solid fa-angles-up" aria-hidden="true"></i> Collapse
                  </button>
                  <button class="reset-filters-btn d-none" id="resetFiltersBtn" type="button">
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset
                  </button>
                </div>
              </div>
            </div>

            <!-- Empty State -->
            <p id="facultyEmpty" class="text-danger my-5 text-center fw-bold d-none">
              <i class="fa-solid fa-circle-exclamation me-2" aria-hidden="true"></i> No matching faculty profiles found.
            </p>

            <!-- 1. ACCORDION VIEW -->
            <div class="faculty-accordion-container" id="accordionExample"></div>

            <!-- 2. GRID VIEW (#11) -->
            <div class="row row-cols-1 row-cols-md-2 g-3 d-none" id="facultyCardsGrid"></div>

            <!-- 3. TABLE VIEW (#10) -->
            <div class="table-responsive pccoe-table-wrap d-none" id="facultyTableWrap">
              <table class="table table-bordered align-middle pccoe-table mb-0" id="facultyDataTable">
                <thead>
                  <tr>
                    <th scope="col" class="text-center w-50px">#</th>
                    <th scope="col">Faculty Member</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Qualifications</th>
                    <th scope="col">Experience</th>
                    <th scope="col">Area of Interest</th>
                    <th scope="col" class="text-center">Profiles</th>
                  </tr>
                </thead>
                <tbody id="facultyTableBody"></tbody>
              </table>
            </div>

          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php
$extraFooterScripts = <<<'HTML'
  <script src="data/faculty-data.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const data = typeof IT_FACULTY_DATA !== 'undefined' ? IT_FACULTY_DATA : [];
    const accordionContainer = document.getElementById('accordionExample');
    const gridContainer = document.getElementById('facultyCardsGrid');
    const tableBody = document.getElementById('facultyTableBody');
    const tableWrap = document.getElementById('facultyTableWrap');
    const emptyAlert = document.getElementById('facultyEmpty');
    const searchInput = document.getElementById('myinput');
    const clearSearchBtn = document.getElementById('clearFacultySearch');
    const categoryPills = document.querySelectorAll('#categoryFilterWrap .filter-pill');
    const visibleCountEl = document.getElementById('visibleCount');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');
    const expandAllBtn = document.getElementById('expandAllBtn');
    const collapseAllBtn = document.getElementById('collapseAllBtn');

    const btnAcc = document.getElementById('btnAccordionView');
    const btnGrid = document.getElementById('btnGridView');
    const btnTable = document.getElementById('btnTableView');

    let currentView = 'accordion';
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

    const counts = {
      all: data.length,
      phd: data.filter(f => /ph\.?\s*d/i.test(f.qualification || '') && !/pur\.?|pursuing/i.test(f.qualification || '')).length,
      leadership: data.filter(f => matchesCategoryFilter(f, 'leadership')).length,
      associate: data.filter(f => matchesCategoryFilter(f, 'associate')).length,
      assistant: data.filter(f => matchesCategoryFilter(f, 'assistant')).length,
      adjunct: data.filter(f => matchesCategoryFilter(f, 'adjunct')).length
    };
    const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    setTxt('totalCount', counts.all);
    setTxt('statAllCount', counts.all);
    setTxt('statPhdCount', counts.phd);
    setTxt('statLeadCount', counts.leadership);
    setTxt('statAssistCount', counts.assistant);
    setTxt('pillAllCount', counts.all);
    setTxt('pillLeadCount', counts.leadership);
    setTxt('pillAssocCount', counts.associate);
    setTxt('pillAssistCount', counts.assistant);
    setTxt('pillAdjunctCount', counts.adjunct);

    function esc(str) {
      return String(str || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    function renderAccordion(list) {
      accordionContainer.innerHTML = '';
      list.forEach(f => {
        const item = document.createElement('div');
        item.className = 'faculty-accordion-item';
        item.dataset.id = f.id;
        item.dataset.category = f.category;

        const badgeClass = f.category === 'leadership' ? 'leadership' : '';
        const personalWebBtn = f.personalWebsite ? `
          <p class="mt-2 mb-0">
            <a href="${esc(f.personalWebsite)}" class="btn-personal-web" target="_blank" rel="noopener noreferrer">
              <i class="fa-solid fa-globe" aria-hidden="true"></i> Personal Website
            </a>
          </p>` : '';
        const scopusBtn = f.scopus ? `
          <a href="${esc(f.scopus)}" target="_blank" rel="noopener noreferrer" class="badge-scopus" title="Scopus Profile">
            <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Scopus Profile
          </a>` : '';
        const scholarBtn = f.googleScholar ? `
          <a href="${esc(f.googleScholar)}" target="_blank" rel="noopener noreferrer" class="badge-scholar" title="Google Scholar Profile">
            <i class="fa-brands fa-google-scholar" aria-hidden="true"></i> Google Scholar Profile
          </a>` : '';
        const emailLink = f.email ? `<a href="mailto:${esc(f.email)}" class="text-navy fw-semibold">${esc(f.email)}</a>` : '';

        item.innerHTML = `
          <button class="faculty-accordion-header" type="button" aria-expanded="false">
            <div class="faculty-header-left">
              <img src="${esc(f.image)}" alt="${esc(f.name)}" class="faculty-thumb-img" loading="lazy" decoding="async">
              <div class="faculty-header-title">
                <span>${esc(f.title || f.name)}</span>
                ${f.designation ? `<span class="faculty-header-badge ${badgeClass}">${esc(f.designation)}</span>` : ''}
              </div>
            </div>
            <i class="fa-solid fa-chevron-down faculty-header-chevron" aria-hidden="true"></i>
          </button>
          <div class="faculty-accordion-body">
            <div class="faculty-profile-split">
              <div class="faculty-profile-left">
                <img src="${esc(f.image)}" alt="${esc(f.name)}" class="faculty-full-photo" loading="lazy" decoding="async">
                <div class="faculty-left-name">${esc(f.name)}</div>
                ${f.designation ? `<div class="faculty-left-desig">${esc(f.designation)}</div>` : ''}
                ${personalWebBtn}
              </div>
              <div class="table-responsive">
                <table class="table table-bordered align-middle pccoe-table faculty-detail-table mb-0">
                  <tbody>
                    <tr><th scope="row">Name</th><td><strong>${esc(f.name)}</strong></td></tr>
                    ${f.designation ? `<tr><th scope="row">Designation</th><td><strong>${esc(f.designation)}</strong></td></tr>` : ''}
                    ${f.qualification ? `<tr><th scope="row">Qualification</th><td>${esc(f.qualification)}</td></tr>` : ''}
                    ${f.experience ? `<tr><th scope="row">Experience</th><td><strong>${esc(f.experience)}</strong></td></tr>` : ''}
                    ${f.aoi ? `<tr><th scope="row">Area of Interest</th><td>${esc(f.aoi)}</td></tr>` : ''}
                    ${emailLink ? `<tr><th scope="row">Email Id</th><td>${emailLink}</td></tr>` : ''}
                    ${(scopusBtn || scholarBtn) ? `
                    <tr>
                      <th scope="row">Research Profiles</th>
                      <td><div class="faculty-scholar-badges">${scopusBtn}${scholarBtn}</div></td>
                    </tr>` : ''}
                  </tbody>
                </table>
              </div>
            </div>
          </div>`;
        accordionContainer.appendChild(item);
      });

      accordionContainer.querySelectorAll('.faculty-accordion-header').forEach(btn => {
        btn.addEventListener('click', () => {
          const parent = btn.parentElement;
          const isOpen = parent.classList.toggle('open');
          btn.setAttribute('aria-expanded', String(isOpen));
        });
      });
    }

    function renderGrid(list) {
      gridContainer.innerHTML = '';
      list.forEach(f => {
        const col = document.createElement('div');
        col.className = 'col';
        const badgeClass = f.category === 'leadership' ? 'leadership' : '';
        const tags = (f.aoi || '').split(',').map(s => s.trim()).filter(Boolean).slice(0, 4)
          .map(t => `<span class="faculty-domain-tag">${esc(t)}</span>`).join('');
        col.innerHTML = `
          <article class="faculty-card h-100 shadow-sm">
            ${f.designation ? `<span class="faculty-card-role-badge ${badgeClass}">${esc(f.designation)}</span>` : ''}
            <div class="faculty-avatar-box">
              <img src="${esc(f.image)}" alt="${esc(f.name)}" class="faculty-avatar-img" loading="lazy" decoding="async">
            </div>
            <h3 class="faculty-card-name">${esc(f.name)}</h3>
            ${f.designation ? `<div class="faculty-card-desig">${esc(f.designation)}</div>` : ''}
            ${f.qualification ? `<div class="faculty-card-qual">${esc(f.qualification)}</div>` : ''}
            ${f.experience ? `<div class="faculty-card-exp"><i class="fa-solid fa-clock" aria-hidden="true"></i> ${esc(f.experience)}</div>` : ''}
            ${tags ? `<div class="faculty-card-domains">${tags}</div>` : ''}
            <div class="faculty-card-actions">
              ${f.email ? `<a href="mailto:${esc(f.email)}" class="faculty-btn-bio"><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email</a>` : ''}
              ${f.personalWebsite ? `<a href="${esc(f.personalWebsite)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Personal Website"><i class="fa-solid fa-globe" aria-hidden="true"></i></a>` : ''}
              ${f.googleScholar ? `<a href="${esc(f.googleScholar)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Google Scholar"><i class="fa-brands fa-google-scholar" aria-hidden="true"></i></a>` : ''}
              ${f.scopus ? `<a href="${esc(f.scopus)}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Scopus"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></a>` : ''}
            </div>
          </article>`;
        gridContainer.appendChild(col);
      });
    }

    function renderTable(list) {
      tableBody.innerHTML = '';
      list.forEach((f, idx) => {
        const tr = document.createElement('tr');
        const icons = [
          f.personalWebsite ? `<a href="${esc(f.personalWebsite)}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon faculty-btn-icon-sm" title="Personal Website"><i class="fa-solid fa-globe" aria-hidden="true"></i></a>` : '',
          f.googleScholar ? `<a href="${esc(f.googleScholar)}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon faculty-btn-icon-sm" title="Google Scholar"><i class="fa-brands fa-google-scholar" aria-hidden="true"></i></a>` : '',
          f.scopus ? `<a href="${esc(f.scopus)}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon faculty-btn-icon-sm" title="Scopus"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></a>` : ''
        ].join(' ');
        tr.innerHTML = `
          <th scope="row" class="text-center fw-bold text-navy">${idx + 1}</th>
          <td>
            <div class="table-faculty-cell">
              <img src="${esc(f.image)}" alt="${esc(f.name)}" class="table-faculty-avatar" loading="lazy" decoding="async">
              <div>
                <div class="table-faculty-name">${esc(f.name)}</div>
                ${f.email ? `<div class="table-faculty-role"><a href="mailto:${esc(f.email)}" class="text-reset">${esc(f.email)}</a></div>` : ''}
              </div>
            </div>
          </td>
          <td><strong>${esc(f.designation)}</strong></td>
          <td><span class="small text-secondary">${esc(f.qualification)}</span></td>
          <td class="fw-semibold text-gold-dark">${esc(f.experience)}</td>
          <td class="small text-secondary mw-250">${esc(f.aoi)}</td>
          <td class="text-center text-nowrap">
            <div class="d-flex gap-1 justify-content-center">
              ${f.email ? `<a href="mailto:${esc(f.email)}" class="faculty-btn-icon faculty-btn-icon-sm" title="Email"><i class="fa-solid fa-envelope" aria-hidden="true"></i></a>` : ''}
              ${icons}
            </div>
          </td>`;
        tableBody.appendChild(tr);
      });
    }

    function applyFilter() {
      const filtered = data.filter(item => {
        const matchesCategory = matchesCategoryFilter(item, activeCategory);
        const hay = `${item.title} ${item.name} ${item.designation} ${item.aoi} ${item.qualification} ${item.email}`.toLowerCase();
        return matchesCategory && (!searchText || hay.includes(searchText));
      });
      if (visibleCountEl) visibleCountEl.textContent = filtered.length;
      if (filtered.length === 0) {
        emptyAlert.classList.remove('d-none');
        accordionContainer.classList.add('d-none');
        gridContainer.classList.add('d-none');
        tableWrap.classList.add('d-none');
      } else {
        emptyAlert.classList.add('d-none');
        accordionContainer.classList.toggle('d-none', currentView !== 'accordion');
        gridContainer.classList.toggle('d-none', currentView !== 'grid');
        tableWrap.classList.toggle('d-none', currentView !== 'table');
      }
      resetFiltersBtn.classList.toggle('d-none', activeCategory === 'all' && searchText === '');
      renderAccordion(filtered);
      renderGrid(filtered);
      renderTable(filtered);
    }

    function setView(view) {
      currentView = view;
      btnAcc.classList.toggle('active', view === 'accordion');
      btnGrid.classList.toggle('active', view === 'grid');
      btnTable.classList.toggle('active', view === 'table');
      applyFilter();
    }

    btnAcc.addEventListener('click', () => setView('accordion'));
    btnGrid.addEventListener('click', () => setView('grid'));
    btnTable.addEventListener('click', () => setView('table'));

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

    expandAllBtn.addEventListener('click', () => {
      accordionContainer.querySelectorAll('.faculty-accordion-item').forEach(i => {
        i.classList.add('open');
        i.querySelector('.faculty-accordion-header')?.setAttribute('aria-expanded', 'true');
      });
    });

    collapseAllBtn.addEventListener('click', () => {
      accordionContainer.querySelectorAll('.faculty-accordion-item').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.faculty-accordion-header')?.setAttribute('aria-expanded', 'false');
      });
    });

    applyFilter();
  });
  </script>
HTML;

include __DIR__ . '/partials/footer.php';
?>
