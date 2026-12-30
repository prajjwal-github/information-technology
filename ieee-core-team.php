<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'IEEE Core Team | PCCOE Information Technology';
$pageDescription = 'IEEE Core Team - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'IEEE Core Team, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'IEEE Core Team';
$breadcrumbs = ['Student Corner', 'IEEE Core Team'];
$sidebarSection = 'student';
$activePage = 'student-dev-welfare.php';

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
              <i class="fa-solid fa-bolt" aria-hidden="true"></i> IEEE CORE TEAM
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 text-center">
              <?php
              $ieeeTeam = [
                ['assets/images/common/mlsc-core-team/faculty-tanuja-patankar.jpg', 'Mrs. Tanuja Patankar', '(SDW Co-ordinator)'],
                ['assets/images/common/ieee-core-team/faculty-shradha-tawade.jpg', 'Mrs. Shradha Tawade', '(ITSA Coordinator)'],
                ['assets/images/undated/ieee-core-team/saloni-khandelwal.jpeg', 'Saloni Khandelwal', 'PCCOE IEEE SB Chair'],
                ['assets/images/undated/ieee-core-team/ishan-toraskar.jpeg', 'Ishan Toraskar', '(Co - Chairperson)'],
                ['assets/images/undated/ieee-core-team/sampada-sawant.jpeg', 'Sampada Sawant', 'IEEE Secretary'],
                ['assets/images/undated/ieee-core-team/kanchan-tale.jpeg', 'Kanchan Tale', 'IEEE Treasurer'],
              ];
              foreach ($ieeeTeam as $member): ?>
              <div class="col">
                <article class="faculty-card profile-card h-100 text-center">
                  <div class="profile-photo-wrap">
                    <img class="profile-photo" alt="<?= pccoe_e($member[1]) ?>" loading="lazy" decoding="async" src="<?= pccoe_e($member[0]) ?>">
                  </div>
                  <h3 class="faculty-card-name"><?= pccoe_e($member[1]) ?></h3>
                  <p class="faculty-card-desig mb-0"><?= pccoe_e($member[2]) ?></p>
                </article>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> IEEE Events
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
