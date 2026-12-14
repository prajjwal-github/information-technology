/* ==========================================================================
   PCCOE – DEPARTMENT OF INFORMATION TECHNOLOGY
   Shared Partial Loader (header, footer, video card, section sidebars)
   ========================================================================== */
(function () {
  var file = location.pathname.split('/').pop().replace(/\.html$/, '').toLowerCase();
  var current = (file === '' ? 'index' : file) + '.html';

  async function loadSlot(selector, url) {
    var slots = document.querySelectorAll(selector);
    if (!slots.length) return;
    var res = await fetch(url, { cache: 'no-store' });
    if (!res.ok) throw new Error('Failed to load ' + url + ' (' + res.status + ')');
    var html = await res.text();
    slots.forEach(function (el) { el.innerHTML = html; });
  }

  function resolveSidebarFile() {
    var sideSlot = document.getElementById('side-menu');
    if (!sideSlot) return null;
    var explicit = sideSlot.getAttribute('data-sidebar');
    if (explicit) return 'partials/sidebar-' + explicit.toLowerCase() + '.html';

    var map = {
      'about.html': 'about', 'vision-mission.html': 'about', 'hod.html': 'about', 'pso.html': 'about', 'bos.html': 'about',
      'faculty-profile.html': 'people', 'admin-staff-profile.html': 'people',
      'b-tech-it.html': 'academics', 'm-tech-it.html': 'academics', 'btechsyllabus.html': 'academics',
      'archives_syllabi.html': 'academics', 'timetables.html': 'academics', 'acalender.html': 'academics',
      'research-coordinator-desk.html': 'research', 'research-area-sigs.html': 'research',
      'patents-and-copyrights.html': 'research', 'publication.html': 'research',
      'research-grants-publications.html': 'research', 'books-published.html': 'research',
      'workshops-conferences.html': 'research', 'entrepreneurship-activities.html': 'research',
      'consultancy-work.html': 'research', 'center-of-excellence.html': 'research',
      'dcoe.html': 'research', 'iot.html': 'research',
      'professional-chapters.html': 'student', 'student-dev-welfare.html': 'student',
      'stud_satisfaction.html': 'student', 'stud-achievements.html': 'student', 'pdc.html': 'student',
      'itsa.html': 'student', 'itsa-event.html': 'student', 'ieee-core-team.html': 'student',
      'codechef-core-team.html': 'student', 'gdgc-core-team.html': 'student', 'mlsc-core-team.html': 'student',
      'nss-and-isr.html': 'student', 'higher-studies.html': 'student',
      'higher-study-cell-events.html': 'student', 'stud-activities.html': 'student',
      'placements.html': 'placements', 'internships.html': 'placements', 'alumini.html': 'placements',
      'training.html': 'placements', 'mou.html': 'placements',
      'infrastructure.html': 'facilities', 'research_facilities.html': 'facilities', 'library.html': 'facilities',
      'activities.html': 'activities', 'workshops.html': 'activities', 'notices.html': 'activities',
      'contact.html': 'activities'
    };
    return 'partials/sidebar-' + (map[current] || 'about') + '.html';
  }

  function markActiveStates() {
    var aliases = {
      'dcoe.html': 'center-of-excellence.html',
      'iot.html': 'center-of-excellence.html',
      'itsa-event.html': 'itsa.html',
      'ieee-core-team.html': 'itsa.html',
      'codechef-core-team.html': 'itsa.html',
      'gdgc-core-team.html': 'itsa.html',
      'mlsc-core-team.html': 'itsa.html',
      'higher-study-cell-events.html': 'higher-studies.html'
    };
    var navMatch = aliases[current] || current;

    document.querySelectorAll('.site-navigation .nav-item').forEach(function (item) {
      var links = item.querySelectorAll('a.nav-link-btn, a.dropdown-item-link');
      links.forEach(function (a) {
        var href = (a.getAttribute('href') || '').split('#')[0].split('/').pop().toLowerCase();
        if (href && href === navMatch) {
          a.classList.add('active');
          a.setAttribute('aria-current', 'page');
          item.classList.add('active');
        }
      });
    });

    document.querySelectorAll('#side-menu a').forEach(function (a) {
      var href = (a.getAttribute('href') || '').split('#')[0].split('/').pop().toLowerCase();
      if (href && href === current) {
        a.classList.add('active');
        a.setAttribute('aria-current', 'page');
      }
    });
  }

  function buildSearchIndex() {
    var items = [];
    document.querySelectorAll('.site-navigation .nav-item').forEach(function (item) {
      var btn = item.querySelector('.nav-link-btn');
      var cat = btn ? btn.textContent.trim() : 'Menu';
      var dropdownLinks = item.querySelectorAll('.dropdown-item-link');
      if (dropdownLinks.length) {
        dropdownLinks.forEach(function (a) {
          items.push({ title: a.textContent.trim(), cat: cat, url: a.getAttribute('href') });
        });
      } else if (btn && btn.getAttribute('href') && btn.getAttribute('href') !== '#') {
        items.push({ title: cat, cat: 'Menu', url: btn.getAttribute('href') });
      }
    });
    // Include extra sub-pages in search
    var extra = [
      { title: 'DevOps Center of Excellence (DCOE)', cat: 'Research', url: 'dcoe.html' },
      { title: 'Internet of Things (IoT) Lab', cat: 'Research', url: 'iot.html' },
      { title: 'ITSA Events', cat: 'Student Corner', url: 'itsa-event.html' },
      { title: 'IEEE Core Team', cat: 'Student Corner', url: 'ieee-core-team.html' },
      { title: 'CodeChef Core Team', cat: 'Student Corner', url: 'codechef-core-team.html' },
      { title: 'GDGC Core Team', cat: 'Student Corner', url: 'gdgc-core-team.html' },
      { title: 'MLSC Core Team', cat: 'Student Corner', url: 'mlsc-core-team.html' },
      { title: 'Higher Study Cell Events', cat: 'Student Corner', url: 'higher-study-cell-events.html' }
    ];
    extra.forEach(function (e) { items.push(e); });
    window.SEARCH_ITEMS = items;
  }

  var sideFile = resolveSidebarFile();
  var tasks = [
    loadSlot('#site-header', 'partials/site-header.html'),
    loadSlot('#site-footer', 'partials/site-footer.html'),
    loadSlot('#video-card', 'partials/video-card.html')
  ];
  if (sideFile) {
    tasks.push(loadSlot('#side-menu', sideFile));
  }

  Promise.all(tasks)
    .then(function () {
      markActiveStates();
      buildSearchIndex();
      window.__itShellReady = true;
      document.dispatchEvent(new CustomEvent('it:shell-ready'));
    })
    .catch(function (err) {
      console.error('Failed to load shared IT partials:', err);
    });
})();
