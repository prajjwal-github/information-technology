<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Research Facilities | PCCOE Information Technology';
$pageDescription = 'Research Facilities - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Research Facilities, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Research Facilities';
$breadcrumbs = ['Facilities', 'Research Facilities'];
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
              <i class="fa-solid fa-video" aria-hidden="true"></i> Reseach &amp; Development Facility &amp; Laboratory
            </h2>
          </div>
          <div class="content-card-body">
            <div class="ratio ratio-16x9 bg-dark rounded overflow-hidden shadow-sm border">
              <video controls preload="metadata" class="w-100 h-100 object-fit-contain">
                <source src="assets/videos/rd_vid.mp4" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
