<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Internet Of Things Lab | PCCOE Information Technology';
$pageDescription = 'Internet Of Things Lab - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Internet Of Things Lab, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Internet Of Things Lab';
$breadcrumbs = ['Research', 'Internet Of Things Lab'];
$sidebarSection = 'research';
$activePage = 'center-of-excellence.php';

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
              <i class="fa-solid fa-microchip" aria-hidden="true"></i> IOT Lab
            </h2>
          </div>
          <div class="content-card-body">
            <h3 class="h6 fw-bold text-navy-dark text-uppercase mb-3">LDCO Mini Project Competition Result</h3>
            <p class="lh-loose text-secondary mb-0">
              1. Winner: Smart Lab &amp; Smart Stairs<br>
              a. Abhishek Pakhmode<br>
              b. Akash Palve
              c. Samiksha Pandit<br>
              d. Divyank Panwar<br>
              <br>
              2" Winner: Temprature &amp; Humidity sensor<br>
              a. Yogada Nimbalkar<br>
              b. Sakshi Londhe<br>
              ¢. Aryaan Madhani<br>
              d. Sanjiwani Kosare<br>
              <br>
              3" Winner: Alcohol detector with vehicle controllong<br>
              a. Pratiksha Gangane<br>
              b. Pragati Gadkar<br>
              c. Sanchi Hisariya<br>
              <br>
              Best Design:
              I. Automatic Solar Tracker:<br>
              a. Bangar Swaraj<br>
              b. Patil Varad
              c. Patil Aradhana<br>
              d. Pawar Vibhuti<br>
              <br>
              2. Smart parking System<br>
              a. Pratham Pingale<br>
              b. Vinay Dangara<br>
              c. Rohan Darandale<br>
              d. Sajan Gaikwad<br>
              <br>
              3. Password door System<br>
              a. Jayesh Deshpande<br>
              b. Pratik Bhandare<br>
              c. Vaibhav Ambhore<br>
              <br>
              Consolation prize:<br>
              1. Bidirectional Counter using IR Sensor<br>
              a. Kevin Jacob
              b. Rushikesh Jadhav<br>
              c. Divesh Gaonkar<br>
              d. Pratik Gurav
              <br>
              2. Biometric Attendance System<br>
              a. Nisha Bhade
              b. Harshada Atalkar<br>
              c. Amrapali Chandanshive<br>
              d. Tisha Nawani
            </p>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-diagram-project" aria-hidden="true"></i> Projects
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-sm-2 g-3">
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/iot/auto-parking-system.webp" data-lightbox-caption="Auto Parking System" tabindex="0" role="button" aria-label="View Auto Parking System">
                  <div class="aiml-gallery-thumb">
                    <img alt="Internet Of Things Lab" loading="lazy" decoding="async" src="assets/images/undated/iot/auto-parking-system.webp">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">Auto Parking System</figcaption>
                </figure>
              </div>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/2023/iot/auto-solar-system.jpg" data-lightbox-caption="Automatic Solar System" tabindex="0" role="button" aria-label="View Automatic Solar System">
                  <div class="aiml-gallery-thumb">
                    <img alt="Internet Of Things Lab" loading="lazy" decoding="async" src="assets/images/2023/iot/auto-solar-system.jpg">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">Automatic Solar System</figcaption>
                </figure>
              </div>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/iot/auto-stop-vehicle.webp" data-lightbox-caption="Auto Stop Vehicle after Alcohol Detection" tabindex="0" role="button" aria-label="View Auto Stop Vehicle after Alcohol Detection">
                  <div class="aiml-gallery-thumb">
                    <img alt="Internet Of Things Lab" loading="lazy" decoding="async" src="assets/images/undated/iot/auto-stop-vehicle.webp">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">Auto Stop Vehicle after Alcohol Detection</figcaption>
                </figure>
              </div>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/iot/smart-stairs.webp" data-lightbox-caption="Smart Stairs" tabindex="0" role="button" aria-label="View Smart Stairs">
                  <div class="aiml-gallery-thumb">
                    <img alt="Internet Of Things Lab" loading="lazy" decoding="async" src="assets/images/undated/iot/smart-stairs.webp">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">Smart Stairs</figcaption>
                </figure>
              </div>
            </div>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
