<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'IT Student Association (ITSA) | PCCOE Information Technology';
$pageDescription = 'IT Student Association (ITSA) - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'IT Student Association (ITSA), PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'IT Student Association (ITSA)';
$breadcrumbs = ['Student Corner', 'IT Student Association (ITSA)'];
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
              <i class="fa-solid fa-people-group" aria-hidden="true"></i> IT Student Association
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 text-center">
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="itsa-event.php">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="ITSA Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/itsa/itsa-logo.png">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-3">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">ITSA Events</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="ieee-core-team.php">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="IEEE Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/itsa/ieee-logo.jpg">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-3">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">IEEE Core Team</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="codechef-core-team.php">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="CodeChef Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/itsa/codechef.png">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-3">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">CodeChef Core Team</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="gdgc-core-team.php">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="GDGC Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/itsa/gdgc-logo.jpg">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-3">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">GDGC Core Team</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="mlsc-core-team.php">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="MLSC Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/itsa/mlsc-logo.jpg">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-3">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">MLSC Core Team</h3>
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
