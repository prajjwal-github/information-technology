<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'NSS &amp; ISR | PCCOE Information Technology';
$pageDescription = 'NSS &amp; ISR - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'NSS &amp; ISR, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'NSS &amp; ISR';
$breadcrumbs = ['Student Corner', 'NSS & ISR'];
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
              <i class="fa-solid fa-hands-helping" aria-hidden="true"></i> About Us
            </h2>
          </div>
          <div class="content-card-body">
            <p class="lh-loose text-secondary mb-2">
              National Service Scheme comes under the Ministry of Youth Affairs and Sports, Government of India and
              NSS cell, Higher and technical education, Govt. of Maharashtra. NSS was launched in Gandhiji's Centenary
              year, 1969-70.
            </p>
            <p class="lh-loose text-secondary mb-2">PCCoE NSS team perform social work by dividing the work in two verticals</p>
            <ul class="text-secondary lh-relaxed mb-0">
              <li>Regular Activities</li>
              <li>Special Winter Camp</li>
            </ul>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-bullseye" aria-hidden="true"></i> Objective and Outcomes
            </h2>
          </div>
          <div class="content-card-body">
            <h3 class="h6 fw-bold text-navy-dark mb-2">Obejctive</h3>
            <ul class="text-secondary lh-relaxed mb-3">
              <li>To inculcate social values and social awareness among the students and provide service to society through programs.</li>
            </ul>
            <h3 class="h6 fw-bold text-navy-dark mb-2">Outcomes</h3>
            <ul class="text-secondary lh-relaxed mb-0">
              <li>Outcome of NSS activities is judged based on number students enrolled vs number of students benefited through the programs</li>
            </ul>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-images" aria-hidden="true"></i> Glimpse of Events
            </h2>
          </div>
          <div class="content-card-body">
            <div id="nssCarousel" class="carousel slide fdp-carousel" data-bs-ride="carousel" aria-label="NSS Glimpse of Events">
              <div class="carousel-inner">
                <?php for ($i = 1; $i <= 5; $i++): $src = "assets/images/undated/nss-and-isr/nss-and-isr-0{$i}.png"; ?>
                <div class="carousel-item<?= $i === 1 ? ' active' : '' ?>">
                  <img src="<?= pccoe_e($src) ?>" class="d-block w-100 object-fit-cover" alt="NSS Glimpse of Events"<?= $i > 1 ? ' loading="lazy" decoding="async"' : '' ?> data-lightbox-src="<?= pccoe_e($src) ?>" data-lightbox-caption="NSS Glimpse of Events">
                </div>
                <?php endfor; ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#nssCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#nssCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
