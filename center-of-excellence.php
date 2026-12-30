<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Center of Excellence | PCCOE Information Technology';
$pageDescription = 'Center of Excellence - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Center of Excellence, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Center of Excellence';
$breadcrumbs = ['Research', 'Center of Excellence'];
$sidebarSection = 'research';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Research Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-award" aria-hidden="true"></i> Center of Excellence
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden text-center">
                  <div class="p-3 bg-light">
                    <div class="ratio ratio-16x9 bg-white">
                      <img alt="Blockchain Center of Excellence (BCOE)" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/center-of-excellence/blockchain.png">
                    </div>
                  </div>
                  <div class="card-body d-flex align-items-center justify-content-center">
                    <h3 class="h6 fw-bold text-navy-dark mb-0">Blockchain Center of Excellence (BCOE)</h3>
                  </div>
                </article>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="dcoe.php">
                  <article class="card h-100 border shadow-sm overflow-hidden text-center">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="DevOps Center of Excellence (DCOE)" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/center-of-excellence/devops.png">
                      </div>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">DevOps Center of Excellence (DCOE)</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="iot.php">
                  <article class="card h-100 border shadow-sm overflow-hidden text-center">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="Internet Of Things Lab" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/center-of-excellence/iot.png">
                      </div>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">Internet Of Things Lab</h3>
                    </div>
                  </article>
                </a>
              </div>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
