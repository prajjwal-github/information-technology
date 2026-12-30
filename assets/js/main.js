/**
 * PCCOE Department of Information Technology
 * Frontend Interactions, Navigation, Filters & Accessibility Controller (AIML Parity)
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initPortalInteractions() {
  if (window.__pccoePortalInteractionsReady) return;
  window.__pccoePortalInteractionsReady = true;
  initAccessibility();
  initStickyNav();
  initHeroSlider();
  initTestimonialSlider();
  initTestimonialReadMore();
  initCounters();
  initMobileNav();
  initActiveNavAndSidebar();
  initAccordionToolbars();
  initGalleryLightbox();
  initBackToTop();
  initNoticeScroll();
  initWelcomePopup();
  initImageFallbacks();
  initPageTransitions();
}

document.addEventListener('DOMContentLoaded', initPortalInteractions);
document.addEventListener('pccoe:site-shell-ready', initPortalInteractions);

/* ==========================================================================
   1. STICKY NAV ELEVATION
   ========================================================================== */
function initStickyNav() {
  const nav = document.querySelector('.site-navigation');
  if (!nav) return;

  const update = () => nav.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', update, { passive: true });
  update();
}

/* ==========================================================================
   2. HERO INTERACTIVE SLIDER (#04)
   ========================================================================== */
function initHeroSlider() {
  const sliderContainer = document.querySelector('.hero-slider');
  if (!sliderContainer) return;

  const slides = sliderContainer.querySelectorAll('.slide-item');
  const dots = sliderContainer.querySelectorAll('.indicator-dot');
  const prevBtn = document.querySelector('.hero-slider .slider-arrow-btn.prev, .broad-slider-container .slider-arrow-btn.prev');
  const nextBtn = document.querySelector('.hero-slider .slider-arrow-btn.next, .broad-slider-container .slider-arrow-btn.next');
  const captionEl = document.getElementById('slideCaptionText') || sliderContainer.querySelector('.hero-caption-text');

  if (!slides.length) return;

  let currentSlide = 0;
  let slideInterval = null;
  const slideDuration = 5500;

  function showSlide(index) {
    slides.forEach((s, i) => {
      s.classList.toggle('active', i === index);
      s.setAttribute('aria-hidden', i === index ? 'false' : 'true');
    });
    dots.forEach((d, i) => d.classList.toggle('active', i === index));
    const cap = slides[index].getAttribute('data-caption') || slides[index].querySelector('img')?.alt || '';
    if (captionEl && cap) captionEl.textContent = cap;
    currentSlide = index;
  }

  function nextSlide() {
    showSlide((currentSlide + 1) % slides.length);
  }

  function prevSlide() {
    showSlide((currentSlide - 1 + slides.length) % slides.length);
  }

  function startAutoplay() {
    stopAutoplay();
    if (!prefersReducedMotion) {
      slideInterval = setInterval(nextSlide, slideDuration);
    }
  }

  function stopAutoplay() {
    if (slideInterval) {
      clearInterval(slideInterval);
      slideInterval = null;
    }
  }

  if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); startAutoplay(); });
  if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); startAutoplay(); });

  dots.forEach((dot, idx) => {
    dot.addEventListener('click', () => {
      showSlide(idx);
      startAutoplay();
    });
  });

  sliderContainer.addEventListener('mouseenter', stopAutoplay);
  sliderContainer.addEventListener('mouseleave', startAutoplay);

  let touchStartX = 0;
  sliderContainer.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
    stopAutoplay();
  }, { passive: true });

  sliderContainer.addEventListener('touchend', (e) => {
    const touchEndX = e.changedTouches[0].screenX;
    if (touchStartX - touchEndX > 50) nextSlide();
    else if (touchEndX - touchStartX > 50) prevSlide();
    startAutoplay();
  }, { passive: true });

  showSlide(0);
  startAutoplay();
}

/* ==========================================================================
   3. TESTIMONIAL SLIDER (#15)
   ========================================================================== */
function initTestimonialSlider() {
  const track = document.querySelector('.testimonial-track');
  const pages = document.querySelectorAll('.testimonial-slide-page');
  const prevBtn = document.querySelector('.testi-nav-btn.prev');
  const nextBtn = document.querySelector('.testi-nav-btn.next');
  const bullets = document.querySelectorAll('.testi-bullet');

  if (!track || !pages.length) return;

  let currentPage = 0;

  function updateTestimonials(pageIndex) {
    track.style.transform = `translateX(-${pageIndex * 100}%)`;
    bullets.forEach((b, i) => b.classList.toggle('active', i === pageIndex));
    currentPage = pageIndex;
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => updateTestimonials((currentPage + 1) % pages.length));
  }
  if (prevBtn) {
    prevBtn.addEventListener('click', () => updateTestimonials((currentPage - 1 + pages.length) % pages.length));
  }
  bullets.forEach((bullet, idx) => {
    bullet.addEventListener('click', () => updateTestimonials(idx));
  });
}

function initTestimonialReadMore() {
  document.querySelectorAll('.testimonial-modern-card .testi-quote').forEach((quote) => {
    if (quote.nextElementSibling?.classList.contains('testi-toggle-btn')) return;
    if ((quote.textContent || '').trim().length <= 360) return;
    quote.classList.add('is-clamped');
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'testi-toggle-btn';
    btn.setAttribute('aria-expanded', 'false');
    btn.textContent = 'Read more';
    btn.addEventListener('click', () => {
      const collapsed = quote.classList.toggle('is-clamped');
      btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      btn.textContent = collapsed ? 'Read more' : 'Read less';
    });
    quote.insertAdjacentElement('afterend', btn);
  });
}

/* ==========================================================================
   4. ANIMATED KPI COUNTERS (#14)
   ========================================================================== */
function initCounters() {
  const counters = document.querySelectorAll('.metric-number[data-target]');
  if (!counters.length) return;

  let animated = false;

  function setFinal(el) {
    const target = parseInt(el.getAttribute('data-target'), 10);
    if (Number.isNaN(target)) return;
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    el.textContent = `${prefix}${target}${suffix}`;
  }

  if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    counters.forEach(setFinal);
    return;
  }

  function countUp(el) {
    const target = parseInt(el.getAttribute('data-target'), 10);
    if (Number.isNaN(target)) return;
    const startVal = parseInt(el.getAttribute('data-start') || '0', 10);
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1600;
    const startTime = performance.now();

    function update(currentTime) {
      const progress = Math.min((currentTime - startTime) / duration, 1);
      const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
      const current = Math.floor(startVal + ease * (target - startVal));
      el.textContent = `${prefix}${current}${suffix}`;
      if (progress < 1) requestAnimationFrame(update);
      else setFinal(el);
    }

    requestAnimationFrame(update);
  }

  const metricsSection = document.querySelector('.metrics-section');
  if (!metricsSection) {
    counters.forEach(countUp);
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting && !animated) {
        animated = true;
        counters.forEach(countUp);
      }
    });
  }, { threshold: 0.25 });

  observer.observe(metricsSection);
}

/* ==========================================================================
   5. MOBILE NAVIGATION, SUBMENUS, SIDEBAR DRAWER & SPOTLIGHT PAUSE (AIML Parity)
   ========================================================================== */
function initMobileNav() {
  const nav = document.querySelector('.site-navigation');
  const drawer = document.getElementById('mobileNavDrawer');
  const toggle = nav?.querySelector('.mobile-menu-toggle');
  if (!drawer || !toggle) return;

  const compact = matchMedia('(max-width: 1199.98px)');
  const close = drawer.querySelector('.mobile-drawer-close');
  const backdrop = document.createElement('div');
  backdrop.className = 'mobile-backdrop';
  backdrop.hidden = true;
  document.body.append(backdrop);
  toggle.setAttribute('aria-controls', drawer.id);

  // Keep landing links navigable independently of their submenu buttons.
  const groups = [...drawer.querySelectorAll('.nav-dropdown')];
  function expand(menu, open) {
    const item = menu.parentElement;
    item.classList.toggle('open', open);
    item.querySelector('.submenu-button')?.setAttribute('aria-expanded', String(open));
    menu.hidden = !open;
    if (open && !compact.matches) {
      menu.style.translate = '';
      const bounds = menu.getBoundingClientRect();
      const shift = Math.max(8 - bounds.left, Math.min(0, innerWidth - 8 - bounds.right));
      menu.style.translate = shift + 'px 0';
    }
  }
  function collapseOthers(except) {
    groups.forEach((menu) => { if (menu !== except) expand(menu, false); });
  }
  groups.forEach((menu, index) => {
    const item = menu.parentElement;
    const link = item.querySelector('.nav-link-btn');
    const chevron = link?.querySelector('.dropdown-chevron');
    const button = document.createElement('button');
    button.className = 'submenu-button';
    button.type = 'button';
    menu.id = 'nav-group-' + index;
    button.setAttribute('aria-controls', menu.id);
    button.setAttribute('aria-label', (link?.textContent.trim() || 'Section') + ' submenu');
    if (chevron) button.append(chevron);
    link?.after(button);
    expand(menu, false);
    button.addEventListener('click', () => {
      collapseOthers(menu);
      expand(menu, menu.hidden);
    });
    item.addEventListener('pointerenter', (event) => {
      if (!compact.matches && event.pointerType === 'mouse') {
        collapseOthers(menu);
        expand(menu, true);
      }
    });
    item.addEventListener('pointerleave', () => {
      if (!compact.matches && !item.contains(document.activeElement)) expand(menu, false);
    });
    item.addEventListener('focusout', (event) => {
      if (!compact.matches && !item.contains(event.relatedTarget)) expand(menu, false);
    });
  });

  const background = [];
  function setDrawer(open, restore = false) {
    collapseOthers();
    drawer.classList.toggle('open', open);
    nav.classList.toggle('drawer-open', open);
    document.documentElement.classList.toggle('nav-drawer-open', open);
    backdrop.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
    drawer.inert = compact.matches && !open;
    if (open) {
      drawer.setAttribute('role', 'dialog');
      drawer.setAttribute('aria-modal', 'true');
      drawer.setAttribute('aria-label', 'Main navigation');
      close?.focus({ preventScroll: true });
      for (let node = drawer; node !== document.body; node = node.parentElement) {
        for (const sibling of node.parentElement.children) {
          if (sibling !== node && sibling !== backdrop && !sibling.inert) {
            sibling.inert = true;
            background.push(sibling);
          }
        }
      }
    } else {
      background.splice(0).forEach((node) => { node.inert = false; });
      ['role', 'aria-modal', 'aria-label'].forEach((name) => drawer.removeAttribute(name));
      if (restore) toggle.focus({ preventScroll: true });
    }
  }
  toggle.addEventListener('click', () => setDrawer(true));
  close?.addEventListener('click', () => setDrawer(false, true));
  backdrop.addEventListener('click', () => setDrawer(false, true));
  drawer.addEventListener('click', (event) => {
    if (event.target.closest('a') && compact.matches) setDrawer(false, true);
  });
  document.addEventListener('click', (event) => {
    if (!drawer.contains(event.target)) collapseOthers();
  });
  document.addEventListener('keydown', (event) => {
    const modal = drawer.classList.contains('open');
    if (event.key === 'Escape') {
      if (modal) setDrawer(false, true);
      else {
        const menu = groups.find((group) => !group.hidden);
        if (menu) {
          menu.previousElementSibling?.focus();
          expand(menu, false);
        }
      }
    }
    if (modal && event.key === 'Tab') {
      const stops = [...drawer.querySelectorAll('a[href],button')].filter((el) => el.getClientRects().length);
      const first = stops[0];
      const last = stops.at(-1);
      if (first && last && document.activeElement === (event.shiftKey ? first : last)) {
        event.preventDefault();
        (event.shiftKey ? last : first).focus();
      }
    }
  });
  compact.addEventListener('change', () => setDrawer(false));
  setDrawer(false);

  // Retain contact and accessibility tools inside mobile drawer without duplicating IDs.
  const strip = document.querySelector('.top-strip');
  if (strip) {
    const marker = document.createComment('Utility strip');
    strip.before(marker);
    const small = matchMedia('(max-width: 768px)');
    function placeStrip() {
      if (small.matches) drawer.append(strip);
      else marker.after(strip);
    }
    placeStrip();
    small.addEventListener('change', placeStrip);
  }

  // Collapse sidebar sitemap & move resources below article on <= 991.98px.
  const article = document.querySelector('.page-article, .main-content-stream');
  const panel = document.getElementById('department-links');
  if (panel && article) {
    const narrow = matchMedia('(max-width: 991.98px)');
    const resources = document.querySelector('.department-resources');
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'department-toggle';
    button.textContent = panel.querySelector('.sidebar-header, .card-header')?.textContent.trim() || 'Department links';
    button.setAttribute('aria-controls', panel.id);
    panel.before(button);
    function showPanel(show) {
      panel.hidden = !show;
      button.setAttribute('aria-expanded', String(show));
    }
    function layout() {
      button.hidden = !narrow.matches;
      showPanel(!narrow.matches);
      if (resources) {
        if (narrow.matches) article.after(resources);
        else panel.after(resources);
      }
    }
    button.addEventListener('click', () => showPanel(panel.hidden));
    narrow.addEventListener('change', layout);
    layout();
  }

  // Spotlight play/pause toggle & focus pause
  const ticker = document.querySelector('.spotlight-ticker-viewport');
  if (ticker) {
    const pause = document.createElement('button');
    pause.className = 'ticker-control';
    pause.type = 'button';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    function setPaused(paused) {
      ticker.classList.toggle('manual', paused);
      ticker.scrollLeft = 0;
      pause.textContent = paused ? '▶' : 'Ⅱ';
      pause.setAttribute('aria-label', (paused ? 'Resume' : 'Pause') + ' Spotlight');
    }
    pause.addEventListener('click', () => setPaused(!ticker.classList.contains('manual')));
    ticker.addEventListener('focusin', (event) => {
      setPaused(true);
      event.target.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    });
    ticker.before(pause);
    motion.addEventListener('change', () => setPaused(motion.matches));
    setPaused(motion.matches);
  }
}

/* ==========================================================================
   6. ACTIVE NAV & SITEMAP SIDEBAR ACCORDION (#07)
   ========================================================================== */
function initActiveNavAndSidebar() {
  const buttons = document.querySelectorAll('.sitemap-group-btn');
  buttons.forEach((button) => button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    buttons.forEach((other) => {
      const show = other === button && open;
      other.closest('.sitemap-group')?.classList.toggle('open', show);
      other.setAttribute('aria-expanded', String(show));
    });
  }));
}

/* ==========================================================================
   7. BOOTSTRAP ACCORDION EXPAND / COLLAPSE TOOLBARS (#09)
   ========================================================================== */
function initAccordionToolbars() {
  if (!window.bootstrap) return;
  document.querySelectorAll('[data-acc-toolbar]').forEach((toolbar) => {
    const targetSel = toolbar.getAttribute('data-acc-toolbar');
    const container = targetSel ? document.querySelector(targetSel) : null;
    if (!container) return;

    toolbar.querySelectorAll('[data-acc-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const expand = btn.getAttribute('data-acc-action') === 'expand';
        container.querySelectorAll('.accordion-collapse').forEach((pane) => {
          const parentAttr = pane.getAttribute('data-bs-parent');
          if (expand && parentAttr) {
            pane.dataset.savedParent = parentAttr;
            pane.removeAttribute('data-bs-parent');
          } else if (!expand && pane.dataset.savedParent) {
            pane.setAttribute('data-bs-parent', pane.dataset.savedParent);
          }
          const inst = bootstrap.Collapse.getOrCreateInstance(pane, { toggle: false });
          if (expand) inst.show();
          else inst.hide();
        });
      });
    });
  });
}

/* ==========================================================================
   8. SHARED GALLERY & POSTER LIGHTBOX MODAL (#16 / #28 / #34)
   ========================================================================== */
function initGalleryLightbox() {
  const modalEl = document.getElementById('lightboxModal');
  const modalImg = document.getElementById('lightboxImage');
  const modalTitle = document.getElementById('lightboxTitle') || document.getElementById('lightboxCaption');
  if (!modalEl || !modalImg || !window.bootstrap) return;

  function openLightbox(trigger) {
    const imgEl = trigger.querySelector('img');
    const src = trigger.getAttribute('data-lightbox-src') || (imgEl ? imgEl.getAttribute('src') : '');
    if (!src) return;
    const caption = trigger.getAttribute('data-lightbox-caption')
      || trigger.querySelector('.aiml-gallery-caption')?.textContent?.trim()
      || (imgEl ? imgEl.getAttribute('alt') : '')
      || 'Image Preview';
    modalImg.src = src;
    modalImg.alt = caption;
    if (modalTitle) modalTitle.textContent = caption;
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }

  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-lightbox-src], .aiml-gallery-card');
    if (!trigger) return;
    if (e.target.closest('a[href]:not([data-lightbox-src]), button:not([data-lightbox-src])')) return;
    e.preventDefault();
    openLightbox(trigger);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    const trigger = e.target.closest('[data-lightbox-src], .aiml-gallery-card');
    if (!trigger || trigger.tagName === 'BUTTON' || trigger.tagName === 'A') return;
    e.preventDefault();
    openLightbox(trigger);
  });
}

/* ==========================================================================
   9. BACK TO TOP BUTTON
   ========================================================================== */
function initBackToTop() {
  const btn = document.getElementById('backToTop') || document.querySelector('.back-to-top-btn');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 350);
  }, { passive: true });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
  });
}

/* ==========================================================================
   10. ACCESSIBILITY CONTROLS
   ========================================================================== */
function initAccessibility() {
  const root = document.documentElement;
  const smaller = document.getElementById('fontDecrease');
  const reset = document.getElementById('fontReset');
  const larger = document.getElementById('fontIncrease');
  const contrast = document.getElementById('contrastToggle');
  const scaleKey = 'pccoeFontScale';
  const contrastKey = 'pccoeContrastHigh';

  function load(key) {
    try { return localStorage.getItem(key); } catch { return null; }
  }
  function save(key, value) {
    try { localStorage.setItem(key, value); } catch { /* Current page only. */ }
  }

  let scale = 100;
  function setScale(value) {
    scale = Math.min(120, Math.max(80, value));
    root.style.fontSize = scale === 100 ? '' : scale + '%';
    if (smaller) smaller.disabled = scale === 80;
    if (larger) larger.disabled = scale === 120;
    save(scaleKey, String(scale));
  }

  function setContrast(enabled) {
    root.classList.toggle('contrast-high', enabled);
    document.body.classList.toggle('contrast-high', enabled);
    if (contrast) {
      contrast.classList.toggle('active', enabled);
      contrast.setAttribute('aria-pressed', String(enabled));
    }
    save(contrastKey, enabled ? '1' : '0');
  }

  setScale(Number(load(scaleKey)) || 100);
  setContrast(load(contrastKey) === '1');
  smaller?.addEventListener('click', () => setScale(scale - 10));
  reset?.addEventListener('click', () => setScale(100));
  larger?.addEventListener('click', () => setScale(scale + 10));
  contrast?.addEventListener('click', () => setContrast(!root.classList.contains('contrast-high')));
}

/* ==========================================================================
   11. NOTICE BOARD AUTO-SCROLL & WELCOME POPUP
   ========================================================================== */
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

function initWelcomePopup() {
  const popup = document.getElementById('welcomePopup');
  if (!popup || !window.bootstrap) return;
  try {
    if (sessionStorage.getItem('welcomePopupSeen')) return;
    sessionStorage.setItem('welcomePopupSeen', '1');
  } catch (e) { /* storage blocked */ }
  setTimeout(() => bootstrap.Modal.getOrCreateInstance(popup).show(), 800);
}

/* ==========================================================================
   12. IMAGE FALLBACKS
   ========================================================================== */
function initImageFallbacks() {
  document.querySelectorAll('img').forEach((img) => {
    img.addEventListener('error', function () {
      if (this.dataset.fallbackApplied) return;
      this.dataset.fallbackApplied = 'true';
      const altText = this.alt || 'PCCOE Information Technology';
      this.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="260" viewBox="0 0 400 260"><rect fill="%23073860" width="100%" height="100%"/><text fill="%23ffffff" x="50%" y="44%" font-family="sans-serif" font-weight="bold" font-size="17" text-anchor="middle">PCCOE Information Technology</text><text fill="%23fbbf24" x="50%" y="60%" font-family="sans-serif" font-size="12" text-anchor="middle">${encodeURIComponent(altText.slice(0, 42))}</text></svg>`;
    });
  });
}

/* ==========================================================================
   13. SMOOTH PAGE TRANSITIONS
   ========================================================================== */
function initPageTransitions() {
  if (prefersReducedMotion) return;
  const content = document.querySelector('.main-layout-grid, .page-article, main.container, .main-content-stream');

  document.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (!link) return;
    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') ||
      href.startsWith('javascript:') || link.target === '_blank' || link.hasAttribute('download')) {
      return;
    }
    try {
      const targetUrl = new URL(link.href, window.location.href);
      if (targetUrl.origin !== window.location.origin) return;
      if (targetUrl.pathname === window.location.pathname && targetUrl.hash) return;
    } catch (_) { return; }

    if (document.startViewTransition) return;

    e.preventDefault();
    if (content) content.classList.add('page-transitioning');
    setTimeout(() => { window.location.href = href; }, 180);
  });
}

/* ==========================================================================
   14. REUSABLE DIRECTORY ACCORDION & SEARCH HELPERS (window.PCCOE_UI)
   ========================================================================== */
window.PCCOE_UI = {
  bindAccordion(containerSelector, expandBtnSelector, collapseBtnSelector) {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    container.addEventListener('click', (e) => {
      const btn = e.target.closest('.faculty-accordion-header');
      if (!btn || btn.dataset.accordionBound) return;
      const item = btn.closest('.faculty-accordion-item');
      if (!item) return;
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    const expandBtn = expandBtnSelector ? document.querySelector(expandBtnSelector) : null;
    const collapseBtn = collapseBtnSelector ? document.querySelector(collapseBtnSelector) : null;

    if (expandBtn) {
      expandBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach((item) => {
          item.classList.add('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'true');
        });
      });
    }

    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach((item) => {
          item.classList.remove('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        });
      });
    }
  },

  bindSearchFilter({ inputSelector, itemSelector, emptySelector, countSelector, totalLabel = 'Items' }) {
    const input = document.querySelector(inputSelector);
    if (!input) return;
    const items = Array.from(document.querySelectorAll(itemSelector));
    const emptyEl = emptySelector ? document.querySelector(emptySelector) : null;
    const countEl = countSelector ? document.querySelector(countSelector) : null;

    input.addEventListener('input', () => {
      const q = input.value.toLowerCase().trim();
      let visible = 0;
      items.forEach((el) => {
        const match = !q || el.textContent.toLowerCase().includes(q);
        el.classList.toggle('d-none', !match);
        if (match) visible++;
      });
      if (emptyEl) emptyEl.classList.toggle('d-none', visible !== 0);
      if (countEl) countEl.innerHTML = `Showing <span class="text-primary fw-bold">${visible}</span> of ${items.length} ${totalLabel}`;
    });
  }
};
