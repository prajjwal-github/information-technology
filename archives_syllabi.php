<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Syllabi Archives | PCCOE Information Technology';
$pageDescription = 'Syllabi Archives - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Syllabi Archives, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Syllabi Archives';
$breadcrumbs = ['Academics', 'Syllabi Archives'];
$sidebarSection = 'academics';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';

$archiveYears = [
    'Syllabi 2024/25' => [
        ['SY BTech IT cycle2 v1', 'assets/pdf/sy-btech-it-cycle2-v1.pdf'],
        ['TY Btech IT cycle1 v3', 'assets/pdf/ty-btech-it-cycle1-v3.pdf'],
        ['Final Year B.Tech IT cycle1 v2', 'assets/pdf/final-year-b-tech-it-cycle1-v2.pdf'],
        ['Honor in Blockchain Technology cycle1 v2', 'assets/pdf/honor-in-blockchain-technology-cycle1-v2.pdf'],
        ['Minor in Software Development cycle1 v2', 'assets/pdf/minor-in-software-development-cycle1-v2.pdf'],
    ],
    'Syllabi 2023/24' => [
        ['BTech. Second Year(version 3)', 'assets/pdf/SY-B.Tech-Information-Technology.pdf'],
        ['BTech. Third Year(version 2)', 'assets/pdf/TY-B.Tech-IT-Engineering.pdf'],
        ['BTech. Final Year(version 1)', 'assets/pdf/Final-Year-B.Tech-IT-Engineering.pdf'],
        ['Honors - BLockchain', 'assets/pdf/Honors_Blockchain_Technology_IT-Comp-E_TC(offered-by-IT).pdf'],
        ['Minor - Software Development', 'assets/pdf/Minor_Software_Development_Civil-Mech-E_TC(Offered-by-IT).pdf'],
        ['Amendment', 'assets/pdf/amendment-2023-2024.pdf'],
    ],
    'Syllabi 2022/23' => [
        ['BTech. Second Year(version 2)', 'assets/pdf/2022-23sy.pdf'],
        ['BTech. Third Year(version 1)', 'assets/pdf/2022-23ty.pdf'],
        ['Honors & Minors(version 1)', 'assets/pdf/honors-and-minors-version1.pdf'],
    ],
    'Syllabi 2021/22' => [
        ['BTech. Second Year(version 1)', 'assets/pdf/2021-22sy.pdf'],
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
        <?php foreach ($archiveYears as $yearTitle => $docs): ?>
          <section class="content-card">
            <div class="content-card-header">
              <h2 class="content-card-title"><i class="fa-solid fa-box-archive" aria-hidden="true"></i> <?= pccoe_e($yearTitle) ?></h2>
              <span class="content-card-badge"><?= count($docs) ?> PDF<?= count($docs) === 1 ? '' : 's' ?></span>
            </div>
            <div class="content-card-body">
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
          </section>
        <?php endforeach; ?>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
