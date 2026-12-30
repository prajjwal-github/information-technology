<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = pccoe_current_page();
$activePage = pccoe_resolved_active_page($activePage ?? null);
$sidebarSection = $sidebarSection ?? '';
$showHomeSidebarExtras = $showHomeSidebarExtras ?? false;
?>
<!-- #07. UNIFIED DEPARTMENT PORTAL SIDEBAR -->
<div class="sitemap-sidebar-card" id="department-links">
  <div class="card-header bg-info text-white text-uppercase py-3 px-3 fw-bold">
    <i class="fa-solid fa-compass" aria-hidden="true"></i> Department Portal
  </div>
  <nav class="sitemap-accordion" aria-label="Department Portal Links">
    <?php foreach ($NAV_MENU as $group): ?>
      <?php if (empty($group['items'])): ?>
        <?php $isDirectActive = pccoe_link_is_active($group['href'], $currentPage, $activePage); ?>
        <div class="sitemap-group">
          <a class="sitemap-direct-link<?= $isDirectActive ? ' active' : '' ?>"
             href="<?= pccoe_e($group['href']) ?>"<?= $isDirectActive ? ' aria-current="page"' : '' ?>>
            <span class="sitemap-group-label">
              <i class="<?= pccoe_e($group['icon']) ?>" aria-hidden="true"></i>
              <span><?= pccoe_e($group['label']) ?></span>
            </span>
            <i class="fa-solid fa-chevron-right fa-xs sitemap-chevron-direct" aria-hidden="true"></i>
          </a>
        </div>
      <?php else: ?>
        <?php
        $isGroupOpen = pccoe_group_is_active($group, $currentPage, $activePage, $sidebarSection);
        ?>
        <div class="sitemap-group<?= $isGroupOpen ? ' open active' : '' ?>">
          <button type="button" class="sitemap-group-btn" aria-expanded="<?= $isGroupOpen ? 'true' : 'false' ?>">
            <span class="sitemap-group-label">
              <i class="<?= pccoe_e($group['icon']) ?>" aria-hidden="true"></i>
              <span><?= pccoe_e($group['label']) ?></span>
            </span>
            <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
          </button>
          <ul class="sitemap-sublist">
            <?php foreach ($group['items'] as $item): ?>
              <?php
              $isExternal = !empty($item['external']);
              $isSubActive = !$isExternal && pccoe_link_is_active($item['href'], $currentPage, $activePage);
              ?>
              <li class="sidebar-nav-item">
                <a class="sitemap-sublink<?= $isSubActive ? ' active' : '' ?>"
                   href="<?= pccoe_e($item['href']) ?>"
                   <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                   <?= $isSubActive ? 'aria-current="page"' : '' ?>>
                  <i class="fa-solid fa-angle-right" aria-hidden="true"></i> <?= pccoe_e($item['label']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</div>

<div class="department-resources">
  <!-- #20. CAMPUS VIRTUAL TOUR VIDEO CARD -->
  <div class="card shadow-sm border-0 mb-4 overflow-hidden sidebar-card">
    <h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">
      <i class="fa-solid fa-video text-warning" aria-hidden="true"></i> <b>Video Section</b>
    </h6>
    <div class="card-body p-3">
      <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm mb-3">
        <iframe src="https://www.youtube.com/embed/vz3CXNBfAaY"
          title="IT Department Virtual Tour" loading="lazy"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <h3 class="h6 fw-bold text-navy-dark mb-1">
        <i class="fa-solid fa-video me-1 text-primary" aria-hidden="true"></i> IT Department Virtual Tour
      </h3>
      <p class="small text-muted mb-2">
        Explore Department of Information Technology classrooms, laboratories, and campus spaces.
      </p>
      <a href="https://youtu.be/vz3CXNBfAaY" target="_blank" rel="noopener noreferrer" class="small fw-bold text-decoration-none">
        <i class="fa-brands fa-youtube text-danger me-1" aria-hidden="true"></i> Watch on YouTube
      </a>
    </div>
  </div>

<?php if ($showHomeSidebarExtras): ?>
  <!-- Notices / News & Announcements -->
  <div class="card shadow-sm border-0 mb-4 overflow-hidden sidebar-card">
    <h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center justify-content-between gap-2">
      <span><i class="fa-solid fa-bell text-warning" aria-hidden="true"></i> <b>NOTICES</b></span>
      <a href="notices.php" class="small fw-bold text-warning">Notices &rarr;</a>
    </h6>
    <div class="px-3 py-2 bg-light border-bottom small fw-bold text-uppercase text-navy-dark">
      NEWS &amp; ANNOUNCEMENTS
    </div>
    <div class="notice-feed notice-scroll" tabindex="0" aria-label="News and announcements">
      <div class="notice-item">
        <a href="https://forms.gle/RMai1bpV2W3gYsWe9" target="_blank" rel="noopener noreferrer" class="notice-link">
          <strong>One-Week International FDP on Next-Generation AI and Industry 5.0</strong> scheduled from 3rd August to 10th August 2026.
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/images/undated/home/fsd-workshop-iic.png" target="_blank" rel="noopener noreferrer" class="notice-link">
          Full STack Developer Readiness
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/images/2026/home/events/innoveda-2026-poster.webp" target="_blank" rel="noopener noreferrer" class="notice-link">
          INNOVEDA 2026- Young Researcher's Conference
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/pdf/one-week-online-fdp-on-security-privacy-and-robustness-in-aiml-and-deep-learning-systems.pdf" target="_blank" rel="noopener noreferrer" class="notice-link">
          "One-Week Online FDP on “Security, Privacy, and Robustness in AI/ML and Deep Learning Systems"
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/pdf/fdp-pccoe-2025-26.pdf" target="_blank" rel="noopener noreferrer" class="notice-link">
          One Week International Faculty Development Programon  Mastering AI with Federated Deep Learning for Edge-Centric Applications
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/pdf/fdp-on-ree-with-ai.pdf" target="_blank" rel="noopener noreferrer" class="notice-link">
          Upcoming National Level Online FDP on-Revolutionizing Engineering Education using Artificial Intelligence: ML, DL and Generative AI, scheduled from 24/03/2025 to 28/03/2025.
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/images/undated/home/ishan-toraskar.jpeg" target="_blank" rel="noopener noreferrer" class="notice-link">
          Heartiest Congratulation to Ishan Toraskar for achieving International Excellence Award in Writing/Poetry organized by The Artist Talks
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/images/2024/home/disha-ieee-award.jpeg" target="_blank" rel="noopener noreferrer" class="notice-link">
          Heartiest congratulations to Disha Kamalaskar on winning the 2024 Outstanding Student Volunteer Award from the IEEE Pune Section
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/images/2024/home/ishan-top-100-writers.jpeg" target="_blank" rel="noopener noreferrer" class="notice-link">
          Congratulations to Ishan Toraskar to secure a position among the Top 100 National Writers in India at the Best Pensith Awards 2024
        </a>
      </div>
      <div class="notice-item">
        <a href="assets/images/undated/home/mulsetu.jpg" target="_blank" rel="noopener noreferrer" class="notice-link">
          Congratulations to team "Mulsetu Agrotech Pvt. Ltd." startup on winning 1st prize of IIC Cell Event Startup Event and has been shortlisted for the Pune IIC Cell Event
        </a>
      </div>
      <div class="notice-item">
        <div class="small text-secondary lh-sm">
          <strong>IT Department Student 2nd time received PCCoE Best Outgoing Student of 2023-24</strong><br>
          Winner is Suraj Jha<br>
          -Twice ICPC regionalist'22,23<br>
          -Placed in Barclays<br>
          IT has won this award earlier also -<br>
          🏆2022 Nupur Kulkarni<br>
          🥈2023 Esha Mohod (Runner Up)<br>
          🏆2024 Suraj Jha<br>
          Congratulations to all the shining stars.
        </div>
      </div>
      <div class="notice-item">
        <div class="small text-secondary lh-sm">
          <strong>An Engaging Learning Experience!</strong><br>
          Renowned ACM India Consultant <a href="https://india.acm.org/education/learning/esp/abhijat-vichare" target="_blank" rel="noopener noreferrer" class="fw-semibold">Dr. Abhijat Vichare</a> Imparts Invaluable Insights on Operating Systems to Third-Year Students by conducting an intriguing lecture.
        </div>
      </div>
      <div class="notice-item">
        <div class="small text-secondary lh-sm">
          <strong>PCET's infinity 90.4 FM New Podcast Series</strong><br>
          <a href="https://youtu.be/Cu03eST5p4Y" target="_blank" rel="noopener noreferrer" class="fw-semibold">"ते सध्या काय करतात"</a> by Mr. Viraj Dhamdhere (2011 batch Alumni)
        </div>
      </div>
      <div class="notice-item">
        <div class="small text-secondary lh-sm">
          Proud to receive 5 awards at the IEEE AGM for students (Rakshi and Laxman), faculty members:<br>
          -Dr. Anuja Jadhav Pathak -Student Branch Counselor of the Year Award and<br>
          -Dr. Ashvini Tonge Ladekar - Professional Member of the Year Award<br>
          Special appreciation to PCCoE for good initiatives like Blockchain Group.
        </div>
      </div>
    </div>
  </div>

  <!-- Need Helpdesk CTA -->
  <div class="card shadow-sm border-0 mb-4 overflow-hidden sidebar-card">
    <h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">
      <i class="fa-solid fa-envelope-open-text text-warning" aria-hidden="true"></i> <b>Contact Us</b>
    </h6>
    <div class="card-body p-3">
      <p class="small text-muted mb-2">Department of Information Technology, PCCOE Pune.</p>
      <a href="contact.php" class="btn btn-primary btn-sm w-100">
        <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Reach IT Office
      </a>
    </div>
  </div>
<?php endif; ?>
</div>
