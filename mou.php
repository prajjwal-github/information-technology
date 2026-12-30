<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'MOU | PCCOE Information Technology';
$pageDescription = 'MOU - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'MOU, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'MOU';
$breadcrumbs = ['Placements', 'MOU'];
$sidebarSection = 'placements';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Placements Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-handshake" aria-hidden="true"></i> MOU
            </h2>
          </div>
          <div class="content-card-body">
            <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/common/mou/mou-collage.webp" data-lightbox-caption="MOU" tabindex="0" role="button" aria-label="View MOU collage">
              <img alt="MOU" loading="lazy" decoding="async" src="assets/images/common/mou/mou-collage.webp">
            </figure>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
