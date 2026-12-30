<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Academic Calender | PCCOE Information Technology';
$pageDescription = 'Academic Calender - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Academic Calender, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Academic Calender';
$breadcrumbs = ['Academics', 'Academic Calender'];
$sidebarSection = 'academics';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';

$calendars = [
    ['B.Tech. 2026-27, Sem-I', 'assets/pdf/ac-btech-2026-27-sem-i.pdf'],
    ['B.Tech. 2025-26, Sem-II', 'assets/pdf/ac-b-tech-2025-26-sem-ii.pdf'],
    ['B.Tech. 2025-26, Sem-I', 'assets/pdf/ac-b-tech-2025-26-sem-i.pdf'],
    ['B.Tech. 2024-25, Sem-II', 'assets/pdf/ac-b-tech-2024-25-sem-ii.pdf'],
    ['B.Tech. 2024-25, Sem-I', 'assets/pdf/event-calender-of-the-department-2024-25-sem-i.pdf'],
    ['Btech. 2023-24', 'assets/pdf/event-calender-of-the-department-2023-24-sem-i.pdf'],
];
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Academics Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Academic Calendar</h2>
            <span class="content-card-badge">6 PDFs</span>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
              <?php foreach ($calendars as [$calTitle, $calHref]): ?>
                <div class="col">
                  <a class="pdf-card h-100" href="<?= pccoe_e($calHref) ?>" target="_blank" rel="noopener noreferrer">
                    <div class="pdf-card-left">
                      <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                      <span class="pdf-title"><?= pccoe_e($calTitle) ?></span>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
