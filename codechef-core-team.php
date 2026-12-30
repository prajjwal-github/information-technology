<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'CodeChef Core Team | PCCOE Information Technology';
$pageDescription = 'CodeChef Core Team - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'CodeChef Core Team, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'CodeChef Core Team';
$breadcrumbs = ['Student Corner', 'CodeChef Core Team'];
$sidebarSection = 'student';
$activePage = 'itsa.php';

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
              <i class="fa-solid fa-code" aria-hidden="true"></i> CodeChef Chapter
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden text-center">
                  <div class="team-avatar-box">
                    <img alt="CodeChef Core Team" loading="lazy" decoding="async" src="assets/images/undated/codechef-core-team/harsh-gulhane.png">
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Harsh Gulhane</h3>
                    <p class="small text-secondary mb-0">(President)</p>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> CodeChef Chapter Events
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
