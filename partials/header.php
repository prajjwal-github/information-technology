<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = pccoe_current_page();
$activePage = pccoe_resolved_active_page($activePage ?? null);
$sidebarSection = $sidebarSection ?? '';
?>
<a class="visually-hidden-focusable skip-to-content" href="#main-content">Skip to main content</a>

<!-- #01. TOP UTILITY STRIP (Matches AIML & ENTC Shell) -->
<header class="top-strip" aria-label="Top Contact and Admission Strip">
  <div class="container">
    <div class="top-strip-inner">
      <div class="top-contact-info">
        <div class="top-contact-item">
          <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
          <a href="tel:<?= pccoe_e(INSTITUTE_PHONE_TEL) ?>" title="Call Admissions Office"><?= pccoe_e(INSTITUTE_PHONE) ?></a>
        </div>
        <span class="strip-divider" aria-hidden="true">|</span>
        <div class="top-contact-item">
          <i class="fa-solid fa-envelope" aria-hidden="true"></i>
          <a href="mailto:<?= pccoe_e(INSTITUTE_EMAIL) ?>" title="Email PCCOE Admissions"><?= pccoe_e(INSTITUTE_EMAIL) ?></a>
        </div>
      </div>

      <div class="top-links">
        <a class="top-enquiry-link" href="http://www.pccoepune.com/international-admissions.php" target="_blank" rel="noopener noreferrer">
          <i class="fa-solid fa-globe" aria-hidden="true"></i> International Admission Enquiry
        </a>
        <span class="strip-divider" aria-hidden="true">|</span>
        <a class="top-enquiry-link" href="https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck" target="_blank" rel="noopener noreferrer">
          <i class="fa-solid fa-bolt" aria-hidden="true"></i> Admission Enquiry
        </a>
        <span class="strip-divider" aria-hidden="true">|</span>
        <a class="top-nav-link" href="http://www.pccoepune.com/faculty-training-opportunities.php" target="_blank" rel="noopener noreferrer">FTO</a>
        <span class="strip-divider" aria-hidden="true">|</span>
        <a class="top-nav-link" href="http://www.pccoepune.com/nirf.php" target="_blank" rel="noopener noreferrer">NIRF</a>
        <span class="strip-divider" aria-hidden="true">|</span>
        <a class="top-nav-link" href="https://www.aicte-india.org/feedback/index.php" target="_blank" rel="noopener noreferrer">AICTE Feedback</a>

        <div class="access-tools" title="Accessibility Adjustments">
          <button type="button" class="access-btn" id="fontDecrease" title="Decrease Font Size" aria-label="Decrease Font Size">A-</button>
          <button type="button" class="access-btn" id="fontReset" title="Normal Font Size" aria-label="Normal Font Size">A</button>
          <button type="button" class="access-btn" id="fontIncrease" title="Increase Font Size" aria-label="Increase Font Size">A+</button>
          <button type="button" class="access-btn" id="contrastToggle" title="Toggle High Contrast" aria-label="Toggle High Contrast"><i class="fa-solid fa-circle-half-stroke" aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- #02. INSTITUTIONAL BRAND HEADER -->
<section class="brand-header" aria-label="Institution identity">
  <div class="container">
    <div class="brand-header-grid">
      <div class="brand-logo-left">
        <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" class="logo-link" title="PCCOE Pune">
          <img src="assets/images/common/logo/pccoe-logo.webp" alt="PCCOE Logo" class="main-logo-img" width="300" height="300">
        </a>
      </div>

      <div class="brand-text-center">
        <div class="trust-title"><?= pccoe_e(TRUST_NAME) ?></div>
        <?php if ($currentPage === 'index.php'): ?>
          <h1 class="college-name"><?= pccoe_e(COLLEGE_NAME) ?></h1>
        <?php else: ?>
          <div class="college-name"><?= pccoe_e(COLLEGE_NAME) ?></div>
        <?php endif; ?>
        <h2 class="dept-title-text">
          <span>DEPARTMENT OF <span class="dept-highlight-name"><?= pccoe_e(DEPT_NAME) ?></span></span>
        </h2>

        <div class="accreditation-ribbon">
          <span class="accreditation-item"><strong>NBA</strong> Accredited</span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item"><strong>NAAC</strong> Accredited with <strong>'A'</strong> Grade</span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item">An <strong>Autonomous</strong> Institute</span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item"><strong>AICTE</strong> Approved</span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item">Permanently Affiliated to <strong>SPPU</strong>, Pune</span>
        </div>
      </div>

      <div class="brand-logo-right">
        <a href="http://pcet.org.in/" class="logo-link" target="_blank" rel="noopener noreferrer" title="PCET Trust Portal">
          <img src="assets/images/common/logo/pcet-trust-logo.webp" alt="PCET Trust Logo" class="trust-logo-img" width="300" height="300">
        </a>
      </div>
    </div>
  </div>
</section>

<!-- #03. STICKY DEPARTMENT NAVIGATION BAR -->
<nav class="site-navigation" aria-label="Main Navigation">
  <div class="container nav-container">
    <div class="mobile-quick-menu" aria-label="Quick Mobile Navigation">
      <a href="index.php" class="mobile-quick-link">Home</a>
      <a href="about.php" class="mobile-quick-link">About Us</a>
      <a href="faculty-profile.php" class="mobile-quick-link">Faculty</a>
      <a href="btechsyllabus.php" class="mobile-quick-link">Syllabus</a>
      <a href="placements.php" class="mobile-quick-link">Placements</a>
      <a href="contact.php" class="mobile-quick-link">Contact</a>
    </div>

    <div class="nav-links-wrapper" id="mobileNavDrawer">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">
          Information Technology
        </span>
        <button type="button" class="mobile-drawer-close" aria-label="Close Navigation Menu">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>

      <ul class="nav-list">
        <?php foreach ($NAV_MENU as $group): ?>
          <?php
          $hasItems = !empty($group['items']);
          $groupActive = pccoe_group_is_active($group, $currentPage, $activePage, '');
          ?>
          <li class="nav-item<?= $groupActive ? ' active' : '' ?>">
            <?php if (!$hasItems): ?>
              <?php $isDirectActive = pccoe_link_is_active($group['href'], $currentPage, $activePage); ?>
              <a href="<?= pccoe_e($group['href']) ?>" class="nav-link-btn<?= $isDirectActive ? ' active' : '' ?>"<?= $isDirectActive ? ' aria-current="page"' : '' ?>>
                <?php if ($group['key'] === 'home'): ?>
                  <i class="<?= pccoe_e($group['icon']) ?>" aria-hidden="true"></i> <?= pccoe_e($group['label']) ?>
                <?php else: ?>
                  <?= pccoe_e($group['label']) ?>
                <?php endif; ?>
              </a>
            <?php else: ?>
              <a href="<?= pccoe_e($group['href']) ?>" class="nav-link-btn">
                <?= pccoe_e($group['label']) ?> <i class="fa-solid fa-chevron-down dropdown-chevron" aria-hidden="true"></i>
              </a>
              <ul class="nav-dropdown">
                <?php foreach ($group['items'] as $item): ?>
                  <?php
                  $isExternal = !empty($item['external']);
                  $itemActive = !$isExternal && pccoe_link_is_active($item['href'], $currentPage, $activePage);
                  ?>
                  <li>
                    <a class="dropdown-item-link<?= $itemActive ? ' active' : '' ?>"
                       href="<?= pccoe_e($item['href']) ?>"
                       <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                       <?= $itemActive ? 'aria-current="page"' : '' ?>>
                      <i class="fa-solid fa-angle-right" aria-hidden="true"></i> <?= pccoe_e($item['label']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="nav-actions">
      <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Open Navigation Menu" aria-expanded="false">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
    </div>
  </div>
</nav>
