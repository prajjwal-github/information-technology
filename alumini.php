<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Alumni | PCCOE Information Technology';
$pageDescription = 'Alumni - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Alumni, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Alumni';
$breadcrumbs = ['Placements', 'Alumni'];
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
              <i class="fa-solid fa-user-graduate" aria-hidden="true"></i> Alumni
            </h2>
          </div>
          <div class="content-card-body">
            <p class="lh-loose text-secondary mb-3">
              PCCoE Alumni Association was formed in the year 2005. We are proud of PCCoE Alumni working in various
              reputed organizations across the globe. The PCCoE Alumni Association has been registered with registrar
              of society’s as per society registration act 1860. The association was registered on 2nd Feb. 2005 at
              Pune with registration number: Maharashtra/150/2005/Pune.
              <br>
              To facilitate interaction between alumni, faculty &amp; current students, we have started separate alumni
              portal :
            </p>
            <a class="btn btn-primary fw-semibold" href="https://pccoepune.almaconnect.com/contributions/sneak_peek" rel="noopener noreferrer" target="_blank">GET CONNECTED ON ALMACONNECT</a>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-award" aria-hidden="true"></i> Distinguised Alumni Felicitation
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-3 g-3">
              <?php for ($i = 1; $i <= 3; $i++): $src = "assets/images/undated/alumini/distinguished-alumni-felicitation-0{$i}.jpg"; ?>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="<?= pccoe_e($src) ?>" data-lightbox-caption="Distinguished Alumni Felicitation" tabindex="0" role="button" aria-label="View Distinguished Alumni Felicitation <?= $i ?>">
                  <div class="aiml-gallery-thumb">
                    <img alt="Distinguished Alumni Felicitation" loading="lazy" decoding="async" src="<?= pccoe_e($src) ?>">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                </figure>
              </div>
              <?php endfor; ?>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-video" aria-hidden="true"></i> Alumni Feedback
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-sm-2 g-4">
              <div class="col">
                <div class="ratio ratio-4x3 bg-dark rounded overflow-hidden shadow-sm">
                  <video controls preload="metadata" class="w-100 h-100 object-fit-contain">
                    <source src="assets/videos/undated/feedback1.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
              </div>
              <div class="col">
                <div class="ratio ratio-4x3 bg-dark rounded overflow-hidden shadow-sm">
                  <video controls preload="metadata" class="w-100 h-100 object-fit-contain">
                    <source src="assets/videos/undated/feedback2.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users" aria-hidden="true"></i> Distinguised Alumni
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
              <?php
              $alumniList = [
                ['assets/images/common/alumini/alumni-vaibhav-jadhav.jpg', 'Vaibhav Jadhav', 'Senior Quality Analyst in Hitachi Solutions'],
                ['assets/images/common/alumini/alumni-vinay-sinwar.jpg', 'Vinay Sinwar', 'SAP sybase and Microsoft SQL Server DBA, Canada'],
                ['assets/images/common/alumini/alumni-vishal-chaudhary.jpg', 'Vishal Chaudhary', 'University of Waterloo, SAP Vancouver'],
                ['assets/images/common/alumini/alumni-raju-gosavi.jpg', 'Raju Gosavi', 'CEO at RSL Private Ltd.'],
                ['assets/images/common/alumini/alumni-rohit-chichore.jpg', 'Rohit Chichore', 'Research Assistant at Lalit Kala Kendra Pune'],
                ['assets/images/common/alumini/alumni-akash-khond.jpg', 'Akash Khond', 'Worked at campus time pune'],
              ];
              foreach ($alumniList as $alum): ?>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="team-avatar-box">
                    <img alt="<?= pccoe_e($alum[1]) ?>" loading="lazy" decoding="async" src="<?= pccoe_e($alum[0]) ?>">
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1"><?= pccoe_e($alum[1]) ?></h3>
                    <p class="small text-secondary mb-0"><?= pccoe_e($alum[2]) ?></p>
                  </div>
                </article>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
