<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'MLSC Core Team | PCCOE Information Technology';
$pageDescription = 'MLSC Core Team - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'MLSC Core Team, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'MLSC Core Team';
$breadcrumbs = ['Student Corner', 'MLSC Core Team'];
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
              <i class="fa-brands fa-microsoft" aria-hidden="true"></i> MLSC (Microsoft Learn Student Chapter-PCCOE)
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row justify-content-center mb-4">
              <div class="col-sm-6 col-md-4">
                <article class="faculty-card profile-card h-100 text-center">
                  <div class="profile-photo-wrap">
                    <img class="profile-photo" alt="Mrs. Tanuja Patankar" loading="lazy" decoding="async" src="assets/images/common/mlsc-core-team/faculty-tanuja-patankar.jpg">
                  </div>
                  <h3 class="faculty-card-name">Mrs. Tanuja Patankar</h3>
                  <p class="faculty-card-desig mb-0">(SDW Co-ordinator)</p>
                </article>
              </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 text-center">
              <?php
              $mlscTeam = [
                ['assets/images/undated/mlsc-core-team/mohit-patil.png', 'MOHIT PATIL', 'MLSC President'],
                ['assets/images/undated/mlsc-core-team/aaditya-deshpande.png', 'Aaditya Deshpande', 'Event Management & Logistics'],
                ['assets/images/undated/mlsc-core-team/smit-sawarkar.png', 'Smit Sawarkar', 'Event Management & Logistics'],
                ['assets/images/undated/mlsc-core-team/ananya-gawade.png', 'Ananya Gawade', 'Accounts & Finance'],
                ['assets/images/undated/mlsc-core-team/sarthak-bagde.png', 'Sarthak Bagde', 'Sponsorship & Marketing'],
                ['assets/images/undated/mlsc-core-team/bhumika-nehete.png', 'Bhumika Nehete', 'Sponsorship & Marketing'],
                ['assets/images/undated/mlsc-core-team/arpita-patki.png', 'Arpita Patki', 'Sponsorship & Marketing'],
                ['assets/images/undated/mlsc-core-team/yashraj-rajapure.png', 'Yashraj Rajapure', 'Photography & Video Editing'],
                ['assets/images/undated/mlsc-core-team/kshitij-hedau.png', 'Kshitij Hedau', 'Design & Media'],
                ['assets/images/undated/mlsc-core-team/rachana-dixit.png', 'Rachana Dixit', 'Design & Media'],
                ['assets/images/undated/mlsc-core-team/rouchi-mahajan.png', 'Rouchi Mahajan', 'AI & Data Science'],
                ['assets/images/undated/mlsc-core-team/adway-aghor.png', 'Adway Aghor', 'AI & Data Science'],
                ['assets/images/undated/mlsc-core-team/pruthviraj-desale.png', 'Pruthviraj Desale', 'Competitive Programming'],
                ['assets/images/undated/mlsc-core-team/rushikesh-nakhale.png', 'Rushikesh Nakhale', 'Competitive Programming'],
                ['assets/images/undated/mlsc-core-team/nandkishor-vasi.png', 'Nandkishor Vasi', 'Web Development'],
                ['assets/images/undated/mlsc-core-team/aditya-gavali.png', 'Aditya Gavali', 'Web Development'],
              ];
              foreach ($mlscTeam as $member): ?>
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
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> MLSC Events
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
