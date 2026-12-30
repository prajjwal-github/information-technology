<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Tutorial Room | PCCOE Information Technology';
$pageDescription = 'Tutorial Room - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Tutorial Room, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Tutorial Room';
$breadcrumbs = ['Facilities', 'Tutorial Room'];
$sidebarSection = 'facilities';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Facilities Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i> Tutorial Room
            </h2>
          </div>
          <div class="content-card-body">
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
