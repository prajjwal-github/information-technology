<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = pccoe_current_page();
$activePage = pccoe_resolved_active_page($activePage ?? null);
$sidebarSection = $sidebarSection ?? '';
?>
<a class="visually-hidden-focusable skip-to-content" href="#main-content">Skip to main content</a>

<!-- #01. TOP UTILITY STRIP -->
<header class="top-strip" aria-label="Top Contact and Admission Strip">
  <div class="container">
    <div class="top-strip-inner">
      <div class="top-contact-info">
        <div class="top-contact-item">
          <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
          <a href="tel:<?= pccoe_e(INSTITUTE_PHONE_TEL) ?>" title="Call PCCOE Admissions"><?= pccoe_e(INSTITUTE_PHONE) ?></a>
        </div>
        <span class="strip-divider" aria-hidden="true">|</span>
        <div class="top-contact-item">
          <i class="fa-solid fa-envelope" aria-hidden="true"></i>
          <a href="mailto:<?= pccoe_e(INSTITUTE_EMAIL) ?>" title="Email PCCOE Office"><?= pccoe_e(INSTITUTE_EMAIL) ?></a>
        </div>
        <div class="top-social-group">
          <?php foreach ($SOCIAL_LINKS as $soc): ?>
            <a href="<?= pccoe_e($soc['href']) ?>" target="_blank" rel="noopener noreferrer" class="top-social-link" title="<?= pccoe_e($soc['label']) ?>" aria-label="<?= pccoe_e($soc['label']) ?>"><i class="<?= pccoe_e($soc['icon']) ?>" aria-hidden="true"></i></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="top-links">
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
        <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" class="logo-link" title="PCCOE Pune Official Website">
          <img src="assets/images/common/logo/pccoe-logo.webp" alt="PCCOE Logo" class="main-logo-img img-fluid">
        </a>
      </div>

      <div class="brand-text-center">
        <div class="trust-title"><?= pccoe_e(TRUST_NAME) ?></div>
        <div class="college-name"><?= pccoe_e(COLLEGE_NAME) ?></div>
        <div class="dept-title-text">
          <i class="fa-solid fa-network-wired" aria-hidden="true"></i>
          <span>DEPARTMENT OF <span class="dept-highlight-name"><?= pccoe_e(DEPT_NAME) ?></span></span>
        </div>

        <div class="accreditation-ribbon">
          <span class="accreditation-item"><i class="fa-solid fa-award" aria-hidden="true"></i><span><strong>NBA</strong> Accredited</span></span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item"><i class="fa-solid fa-star" aria-hidden="true"></i><span><strong>NAAC</strong> Accredited with <strong>'A'</strong> Grade</span></span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item"><i class="fa-solid fa-building-columns" aria-hidden="true"></i><span>An <strong>Autonomous</strong> Institute</span></span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item"><i class="fa-solid fa-check-double" aria-hidden="true"></i><span><strong>AICTE</strong> Approved</span></span>
          <span class="accreditation-sep" aria-hidden="true">&bull;</span>
          <span class="accreditation-item"><i class="fa-solid fa-university" aria-hidden="true"></i><span>Permanently Affiliated to <strong>SPPU</strong>, Pune</span></span>
        </div>
      </div>

      <div class="brand-logo-right">
        <a href="http://pcet.org.in/" target="_blank" rel="noopener noreferrer" class="logo-link" title="PCET Trust Portal">
          <img src="assets/images/common/logo/pcet-trust-logo.webp" alt="PCET Trust Logo" class="trust-logo-img img-fluid">
        </a>
      </div>
    </div>
  </div>
</section>

<!-- #03. STICKY DEPARTMENT NAVIGATION BAR -->
<nav class="site-navigation" aria-label="Main Department Navigation">
  <div class="container nav-container">
    <div class="mobile-quick-menu" aria-label="Quick Navigation">
      <a href="index.php" class="mobile-quick-link">Home</a>
      <a href="about.php" class="mobile-quick-link">About</a>
      <a href="faculty-profile.php" class="mobile-quick-link">Faculty</a>
      <a href="btechsyllabus.php" class="mobile-quick-link">Syllabus</a>
      <a href="placements.php" class="mobile-quick-link">Placements</a>
      <a href="contact.php" class="mobile-quick-link">Contact</a>
    </div>

    <div class="nav-links-wrapper" id="mobileNavDrawer">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">
          <i class="fa-solid fa-network-wired" aria-hidden="true"></i> Information Technology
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
                  <span class="nav-link-inner"><i class="<?= pccoe_e($group['icon']) ?>" aria-hidden="true"></i> <?= pccoe_e($group['label']) ?></span>
                <?php else: ?>
                  <?= pccoe_e($group['label']) ?>
                <?php endif; ?>
              </a>
            <?php else: ?>
              <a href="<?= pccoe_e($group['href']) ?>" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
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
      <button type="button" class="mobile-menu-toggle" aria-label="Open Navigation Menu" aria-controls="mobileNavDrawer" aria-expanded="false">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
    </div>
  </div>
</nav>
