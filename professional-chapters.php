<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Professional Body Student Chapter | PCCOE Information Technology';
$pageDescription = 'Professional Body Student Chapter - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Professional Body Student Chapter, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Professional Body Student Chapter';
$breadcrumbs = ['Student Corner', 'Professional Body Student Chapter'];
$sidebarSection = 'student';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Student Corner Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users-rectangle" aria-hidden="true"></i> Professional Body Student Chapter
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 text-center">
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block" href="https://www.ieee.org" rel="noopener noreferrer" target="_blank">
                    <div class="ratio ratio-16x9 bg-white">
                      <img alt="IEEE Professional Body Student Chapter" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/professional-chapters/ieee-logo.jpg">
                    </div>
                  </a>
                  <div class="card-footer bg-white border-top py-2">
                    <a class="btn btn-primary btn-sm fw-semibold" href="https://www.ieee.org" rel="noopener noreferrer" target="_blank">Click Here</a>
                  </div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block" href="https://gdgcpccoe.vercel.app/" rel="noopener noreferrer" target="_blank">
                    <div class="ratio ratio-16x9 bg-white">
                      <img alt="GDGC Professional Body Student Chapter" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/professional-chapters/gdgc-logo.jpg">
                    </div>
                  </a>
                  <div class="card-footer bg-white border-top py-2">
                    <a class="btn btn-primary btn-sm fw-semibold" href="https://gdgcpccoe.vercel.app/" rel="noopener noreferrer" target="_blank">Click Here</a>
                  </div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block" href="https://mlscpccoe.pages.dev/" rel="noopener noreferrer" target="_blank">
                    <div class="ratio ratio-16x9 bg-white">
                      <img alt="MLSC Professional Body Student Chapter" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/professional-chapters/mlsc-logo.jpg">
                    </div>
                  </a>
                  <div class="card-footer bg-white border-top py-2">
                    <a class="btn btn-primary btn-sm fw-semibold" href="https://mlscpccoe.pages.dev/" rel="noopener noreferrer" target="_blank">Click Here</a>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
