/* ==========================================================================
   PCCOE – DEPARTMENT OF INFORMATION TECHNOLOGY
   Interactive Behaviour
   ========================================================================== */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let shellInitialized = false;

function initShellBehaviour() {
  if (shellInitialized) return;
  shellInitialized = true;
  initStickyNav();
  initMobileNav();
  initBackToTop();
  initSearch();
  initAccessibility();
}

function initPageBehaviour() {
  initScrollProgress();
  initReveal();
  initNoticeScroll();
  initWelcomePopup();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initPageBehaviour);
} else {
  initPageBehaviour();
}

if (window.__itShellReady) {
  initShellBehaviour();
} else {
  document.addEventListener('it:shell-ready', initShellBehaviour);
}

/* 1. STICKY MENU SHADOW */
function initStickyNav() {
  const nav = document.querySelector('.site-navigation');
  if (!nav) return;
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* 2. MOBILE MENU DRAWER */
function initMobileNav() {
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const drawer = document.querySelector('.nav-links-wrapper');
  if (!toggleBtn || !drawer) return;

  const backdrop = document.createElement('div');
  backdrop.className = 'mobile-backdrop';
  document.body.appendChild(backdrop);

  const isMobile = () => window.innerWidth <= 992;

  function open() {
    drawer.classList.add('open');
    backdrop.classList.add('show');
    toggleBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function close() {
    drawer.classList.remove('open');
    backdrop.classList.remove('show');
    toggleBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  toggleBtn.addEventListener('click', () => (drawer.classList.contains('open') ? close() : open()));
  backdrop.addEventListener('click', close);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') close();
  });

  document.querySelectorAll('.nav-item').forEach((item) => {
    const dropdown = item.querySelector('.nav-dropdown');
    const trigger = item.querySelector('.nav-link-btn');
    if (!dropdown || !trigger) return;
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      if (isMobile()) {
        const isOpen = item.classList.toggle('open');
        trigger.setAttribute('aria-expanded', String(isOpen));
      }
    });
  });

  drawer.querySelectorAll('.dropdown-item-link').forEach((link) => link.addEventListener('click', close));
}

/* 3. BACK-TO-TOP BUTTON */
function initBackToTop() {
  const btn = document.querySelector('.back-to-top-btn');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 350);
  }, { passive: true });
  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
  });
}

/* 4. QUICK SEARCH (Ctrl + K) */
function initSearch() {
  const modalEl = document.getElementById('searchModal');
  const input = document.getElementById('siteSearchInput');
  const results = document.getElementById('searchResults');
  if (!modalEl || !input || !results || !window.bootstrap) return;

  const items = window.SEARCH_ITEMS || [];
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

  const escapeHtml = (text) =>
    String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  function render(list) {
    if (!list.length) {
      results.innerHTML = '<p class="search-empty">No matching results. Try another word.</p>';
      return;
    }
    results.innerHTML = list
      .map((item) => {
        const externalAttrs = /^https?:\/\//.test(item.url) ? ' target="_blank" rel="noopener noreferrer"' : '';
        return (
          '<a class="search-result" href="' + escapeHtml(item.url) + '"' + externalAttrs + '>' +
            '<span class="search-result-cat">' + escapeHtml(item.cat) + '</span>' +
            '<span class="search-result-title">' + escapeHtml(item.title) + '</span>' +
          '</a>'
        );
      })
      .join('');
  }

  modalEl.addEventListener('show.bs.modal', () => {
    input.value = '';
    render(items.slice(0, 8));
  });
  modalEl.addEventListener('shown.bs.modal', () => input.focus());
  results.addEventListener('click', (e) => {
    if (e.target.closest('a')) modal.hide();
  });

  input.addEventListener('input', () => {
    const q = input.value.toLowerCase().trim();
    render(q ? items.filter((item) => (item.title + ' ' + item.cat).toLowerCase().includes(q)) : items.slice(0, 8));
  });

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      modal.show();
    }
  });
}

/* 5. FONT SIZE & HIGH CONTRAST */
function initAccessibility() {
  const body = document.body;
  const on = (id, fn) => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('click', fn);
  };
  on('fontIncrease', () => body.classList.add('text-large'));
  on('fontDecrease', () => body.classList.remove('text-large'));
  on('fontReset', () => body.classList.remove('text-large', 'contrast-high'));
  on('contrastToggle', () => body.classList.toggle('contrast-high'));
}

/* 6. SCROLL PROGRESS BAR */
function initScrollProgress() {
  const bar = document.createElement('div');
  bar.className = 'scroll-progress';
  document.body.appendChild(bar);
  const update = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
  };
  window.addEventListener('scroll', update, { passive: true });
  update();
}

/* 7. SCROLL REVEAL */
function initReveal() {
  const items = document.querySelectorAll('.reveal');
  if (!items.length) return;
  if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('is-visible'));
    return;
  }
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        el.style.transitionDelay = (el.dataset.delay || 0) + 'ms';
        el.classList.add('is-visible');
        observer.unobserve(el);
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );
  items.forEach((el) => observer.observe(el));
}

/* 8. NOTICES AUTO-SCROLL */
function initNoticeScroll() {
  const box = document.querySelector('.notice-scroll');
  if (!box || prefersReducedMotion) return;
  let paused = false;
  const pause = () => { paused = true; };
  const resume = () => { paused = false; };
  box.addEventListener('mouseenter', pause);
  box.addEventListener('mouseleave', resume);
  box.addEventListener('focusin', pause);
  box.addEventListener('focusout', resume);
  box.addEventListener('touchstart', pause, { passive: true });

  let position = 0;
  setInterval(() => {
    if (paused || box.scrollHeight <= box.clientHeight) return;
    position = Math.abs(box.scrollTop - position) > 2 ? box.scrollTop : position;
    position += 1;
    if (position >= box.scrollHeight - box.clientHeight) position = 0;
    box.scrollTop = position;
  }, 50);
}

/* 9. WELCOME POP-UP */
function initWelcomePopup() {
  const popup = document.getElementById('welcomePopup');
  if (!popup || !window.bootstrap) return;
  try {
    if (sessionStorage.getItem('welcomePopupSeen')) return;
    sessionStorage.setItem('welcomePopupSeen', '1');
  } catch (e) { /* storage blocked */ }
  setTimeout(() => bootstrap.Modal.getOrCreateInstance(popup).show(), 800);
}
