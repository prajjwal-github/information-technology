<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Timetable | PCCOE Information Technology';
$pageDescription = 'Timetable - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Timetable, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Timetable';
$breadcrumbs = ['Academics', 'Timetable'];
$sidebarSection = 'academics';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';

$timetables = [
    'A.Y. 2026-27, Sem-1' => [
        ['BTech. Second Year, Div A', 'assets/pdf/btech-second-year-div-a-2026-27-sem1.pdf'],
        ['BTech. Second Year, Div B', 'assets/pdf/btech-second-year-div-b-2026-27-sem1.pdf'],
        ['BTech. Third Year, Div A', 'assets/pdf/btech-third-year-div-a-2026-27-sem1.pdf'],
        ['BTech. Third Year, Div B', 'assets/pdf/btech-third-year-div-b-2026-27-sem1.pdf'],
        ['BTech. Final Year, Div A', 'assets/pdf/btech-final-year-div-a-2026-27-sem1.pdf'],
        ['BTech. Final Year, Div B', 'assets/pdf/btech-final-year-div-b-2026-27-sem1.pdf'],
    ],
    'A.Y. 2025-26, Sem-2' => [
        ['BTech. Second Year, Div A', 'assets/pdf/btech-second-year-div-a-2025-26-sem2.pdf'],
        ['BTech. Second Year, Div B', 'assets/pdf/btech-second-year-div-b-2025-26-sem2.pdf'],
        ['BTech. Third Year, Div A', 'assets/pdf/btech-third-year-div-a-2025-26-sem2.pdf'],
        ['BTech. Third Year, Div B', 'assets/pdf/btech-third-year-div-b-2025-26-sem2.pdf'],
    ],
    'A.Y. 2025-26, Sem-1' => [
        ['BTech. Second Year, Div A', 'assets/pdf/btech-second-year-div-a.pdf'],
        ['BTech. Second Year, Div B', 'assets/pdf/btech-second-year-div-b.pdf'],
        ['BTech. Third Year, Div A', 'assets/pdf/btech-third-year-div-a.pdf'],
        ['BTech. Third Year, Div B', 'assets/pdf/btech-third-year-div-b.pdf'],
        ['BTech. Final Year, Div A', 'assets/pdf/btech-final-year-div-a.pdf'],
        ['BTech. Final Year, Div B', 'assets/pdf/btech-final-year-div-b.pdf'],
    ],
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
            <h2 class="content-card-title"><i class="fa-solid fa-table-cells" aria-hidden="true"></i> TimeTable</h2>
          </div>
          <div class="content-card-body">
            <?php
            $lastTermKey = array_key_last($timetables);
            foreach ($timetables as $termLabel => $docs):
                $marginClass = ($termLabel === $lastTermKey) ? 'mb-0' : 'mb-4';
            ?>
              <div class="<?= $marginClass ?>">
                <h3 class="h6 fw-bold text-navy-dark mb-3 pb-2 border-bottom">
                  <i class="fa-solid fa-calendar-week text-primary me-2" aria-hidden="true"></i> <?= pccoe_e($termLabel) ?>
                </h3>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                  <?php foreach ($docs as [$docTitle, $docHref]): ?>
                    <div class="col">
                      <a class="pdf-card h-100" href="<?= pccoe_e($docHref) ?>" target="_blank" rel="noopener noreferrer">
                        <div class="pdf-card-left">
                          <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                          <span class="pdf-title"><?= pccoe_e($docTitle) ?></span>
                        </div>
                        <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                      </a>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
