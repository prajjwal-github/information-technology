/**
 * Shared PCCOE IT page shell loader (aligned with PCCOE Computer Dept).
 * Header, navigation, footer and video card live in partials/.
 */
(function () {
  var baseAttrEl = document.querySelector('[data-pccoe-base]');
  var basePath = baseAttrEl ? baseAttrEl.getAttribute('data-pccoe-base') : '';
  var siteRoot = new URL(basePath || './', window.location.href);

  async function loadPartial(selector, file) {
    var slots = Array.from(document.querySelectorAll(selector));
    if (!slots.length) return;

    var response = await fetch(new URL(file, siteRoot), { cache: 'no-store' });
    if (!response.ok) throw new Error('Could not load ' + file + ': ' + response.status);
    var html = await response.text();
    slots.forEach(function (slot) { slot.innerHTML = html; });
  }

  function currentPageName() {
    var pathname = window.location.pathname;
    var raw = decodeURIComponent(pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();
    return raw.endsWith('.html') ? raw : raw + '.html';
  }

  function setActiveNavigation() {
    var currentPage = currentPageName();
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
    var activePage = aliases[currentPage] || currentPage;
    var links = Array.from(document.querySelectorAll('.site-navigation a.nav-link-btn, .site-navigation a.dropdown-item-link'));

    links.forEach(function (link) {
      var href = link.getAttribute('href');
      if (!href || href === '#') return;

      var linkUrl;
      try { linkUrl = new URL(href, window.location.href); } catch (_) { return; }
      if (linkUrl.origin !== window.location.origin) return;

      var linkPage = decodeURIComponent(linkUrl.pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();
      if (!linkPage.endsWith('.html')) linkPage += '.html';
      var matches = linkPage === activePage || (currentPage === 'index.html' && (href === './' || href === 'index.html'));
      if (!matches) return;

      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
      var navItem = link.closest('.nav-item');
      if (navItem) navItem.classList.add('active');
    });
  }

  function markActiveSidebarLinks(container, currentPage) {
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
    var activePage = aliases[currentPage] || currentPage;
    container.querySelectorAll('a.list-group-item').forEach(function (a) {
      var href = (a.getAttribute('href') || '').split('#')[0].split('/').pop().toLowerCase();
      if (href === currentPage || href === activePage) {
        a.classList.add('active');
        a.setAttribute('aria-current', 'page');
      }
    });
  }

  async function loadSidebars() {
    var slots = Array.from(document.querySelectorAll('[data-pccoe-sidebar]'));
    if (!slots.length) return;

    var currentPage = currentPageName();

    var aliases = {
      about: 'about us',
      student: 'student corner'
    };

    var navItems = Array.from(document.querySelectorAll('.site-navigation .nav-item'));

    await Promise.all(slots.map(async function (slot) {
      var rawKey = (slot.getAttribute('data-pccoe-sidebar') || '').toLowerCase().trim();
      var targetName = aliases[rawKey] || rawKey;

      // 1. Match top-level dropdown in partials/site-header.html
      var matchedItem = navItems.find(function (item) {
        var btn = item.querySelector('.nav-link-btn');
        var dropdown = item.querySelector('.nav-dropdown');
        if (!btn || !dropdown) return false;
        return btn.textContent.trim().toLowerCase() === targetName;
      });

      if (matchedItem) {
        var titleText = matchedItem.querySelector('.nav-link-btn').textContent.trim();
        var links = Array.from(matchedItem.querySelectorAll('.dropdown-item-link'));
        var linksHtml = links.map(function (link) {
          var href = link.getAttribute('href') || '#';
          var targetAttr = link.getAttribute('target') ? ' target="' + link.getAttribute('target') + '" rel="noopener noreferrer"' : '';
          var label = link.textContent.trim();
          return '<a href="' + href + '" class="list-group-item list-group-item-action"' + targetAttr + '>' +
            '<i class="fa-solid fa-angle-right me-2" aria-hidden="true"></i> ' + label +
            '</a>';
        }).join('');

        slot.innerHTML =
          '<div class="card shadow-sm border-0 mb-4 overflow-hidden">' +
            '<h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">' +
              '<i class="fa-solid fa-compass" aria-hidden="true"></i> <b>' + titleText + '</b>' +
            '</h6>' +
            '<div class="list-group list-group-flush">' + linksHtml + '</div>' +
          '</div>';
        markActiveSidebarLinks(slot, currentPage);
        return;
      }

      // 2. Fallback to partials/sidebar-<section>.html
      var partialPath = 'partials/sidebar-' + rawKey + '.html';
      try {
        var resp = await fetch(new URL(partialPath, siteRoot), { cache: 'no-store' });
        if (!resp.ok) return;
        slot.innerHTML = await resp.text();
        markActiveSidebarLinks(slot, currentPage);
      } catch (_) {}
    }));
  }

  Promise.all([
    loadPartial('[data-pccoe-header]', 'partials/site-header.html'),
    loadPartial('[data-pccoe-video]', 'partials/video-card.html'),
    loadPartial('[data-pccoe-footer]', 'partials/site-footer.html')
  ]).then(function () {
    setActiveNavigation();
    return loadSidebars();
  }).then(function () {
    window.__itShellReady = true;
    document.dispatchEvent(new CustomEvent('pccoe:site-shell-ready'));
  }).catch(function (error) {
    console.error('PCCOE IT shared components failed to load.', error);
  });
})();
