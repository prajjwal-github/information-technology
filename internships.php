<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Internships | PCCOE Information Technology';
$pageDescription = 'Internships - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Internships, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Internships';
$breadcrumbs = ['Placements', 'Internships'];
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
              <i class="fa-solid fa-briefcase" aria-hidden="true"></i> Internship Highlights
            </h2>
          </div>
          <div class="content-card-body d-flex flex-column gap-4">
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/internships/atharva-deshmukh-international-internship.webp" data-lightbox-caption="International Internship" tabindex="0" role="button" aria-label="View International Internship 1">
                  <div class="ratio ratio-4x3 bg-white">
                    <img alt="International Internship" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/undated/internships/atharva-deshmukh-international-internship.webp">
                  </div>
                </figure>
              </div>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/internships/suyash-nehete-international-internship.webp" data-lightbox-caption="International Internship" tabindex="0" role="button" aria-label="View International Internship 2">
                  <div class="ratio ratio-4x3 bg-white">
                    <img alt="International Internship" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/undated/internships/suyash-nehete-international-internship.webp">
                  </div>
                </figure>
              </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3">
              <div class="col">
                <div class="metric-card accent-cyan h-100">
                  <div class="metric-icon-box"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
                  <div>
                    <div class="metric-label mb-1">Suyash Nehete</div>
                    <p class="small text-secondary mb-1">Company: Tenfins Consulting Boulder, Colorado, USA</p>
                    <p class="small fw-semibold text-navy-dark mb-0">Stipend: 1,10,000</p>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="metric-card accent-gold h-100">
                  <div class="metric-icon-box"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
                  <div>
                    <div class="metric-label mb-1">Rutuja More</div>
                    <p class="small text-secondary mb-1">Company: Morgan Stanley</p>
                    <p class="small fw-semibold text-navy-dark mb-0">Stipend: 87,000</p>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="metric-card accent-sky h-100">
                  <div class="metric-icon-box"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
                  <div>
                    <div class="metric-label mb-1">Rahul Badgujar</div>
                    <p class="small text-secondary mb-1">Company: Data Insights DWC LLC</p>
                    <p class="small fw-semibold text-navy-dark mb-0">Stipend: 65,000</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0">
                <thead>
                  <tr>
                    <th scope="col">Sr.No</th>
                    <th scope="col">Name of Student</th>
                    <th scope="col">Company name</th>
                    <th scope="col">Stipend Amount (₹)</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><td>1</td><td>BHALA KUNAL SHARAD</td><td>IBM-ISDL</td><td>30,000</td></tr>
                  <tr><td>2</td><td>SONAWANE DHANANJAY GANESH</td><td>IBM-ISDL</td><td>30,000</td></tr>
                  <tr><td>3</td><td>KEVIN JACOB</td><td>Syngenta</td><td>30,000</td></tr>
                  <tr><td>4</td><td>DUBEY JAISHREE RAJSANTOSH</td><td>TSYS</td><td>25,000</td></tr>
                  <tr><td>5</td><td>MALI SHREYAS SANJAY</td><td>TSYS</td><td>25,000</td></tr>
                  <tr><td>6</td><td>PATIL PRATHAMESH ANIL</td><td>Connectwise</td><td>25,000</td></tr>
                  <tr><td>7</td><td>JAIN RAKSHIT ANILKUMAR</td><td>PTC</td><td>22,000</td></tr>
                  <tr><td>8</td><td>PANDIT SAMIKSHA SHIVAJI</td><td>PTC Software</td><td>22,000</td></tr>
                  <tr><td>9</td><td>SONI ADITI SANTOSH</td><td>PTC</td><td>22,000</td></tr>
                  <tr><td>10</td><td>PATIL VIRAJ SUHAS</td><td>Greensun Solutions Pvt. Ltd.</td><td>18,000</td></tr>
                  <tr><td>11</td><td>KULKARNI GANDHARV NITIN</td><td>Marma Innovations</td><td>15,000</td></tr>
                  <tr><td>12</td><td>NIPANKAR MADHUKRISHNA VINOD</td><td>BMC Software</td><td>14,000</td></tr>
                  <tr><td>13</td><td>JADHAV ADITYA INDRAJEET</td><td>Linescripts software</td><td>10,000</td></tr>
                  <tr><td>14</td><td>MALNAS TAJJUDDIN SIRAJUDDIN</td><td>Tradlie</td><td>8,000</td></tr>
                  <tr><td>15</td><td>UMEKAR DIPALI NARENDRA</td><td>Dynamatix Analytics Pvt Ltd</td><td>4,000</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> List of Internship
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <div class="col">
                <a class="pdf-card h-100" href="assets/pdf/internship-list-2024-25.pdf" rel="noopener noreferrer" target="_blank">
                  <div class="pdf-card-left">
                    <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                    <div>
                      <span class="pdf-title d-block">Internship list 2024-25</span>
                      <span class="pdf-meta">View</span>
                    </div>
                  </div>
                  <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-download"></i></span>
                </a>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-building" aria-hidden="true"></i> INDUSTRIAL INSTITUTE INTERACTION
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-2 row-cols-sm-4 g-3">
              <?php
              $internRecruiters = [
                ['assets/images/common/placements/capgemini.png', 'Capgemini'],
                ['assets/images/common/placements/directi.png', 'Directi'],
                ['assets/images/common/placements/amazon.png', 'Amazon'],
                ['assets/images/common/placements/accenture.png', 'Accenture'],
                ['assets/images/common/placements/yardi.png', 'Yardi'],
                ['assets/images/common/placements/tcs.png', 'TCS'],
                ['assets/images/common/placements/vmware.png', 'VMware'],
                ['assets/images/common/placements/schlumberger.png', 'Schlumberger'],
                ['assets/images/common/placements/morgan-stanley.png', 'Morgan Stanley'],
                ['assets/images/common/placements/ibm.png', 'IBM'],
                ['assets/images/common/placements/quantiphi.png', 'Quantiphi'],
              ];
              foreach ($internRecruiters as $rec): ?>
              <div class="col">
                <div class="pccoe-recruiter-logo-card" title="<?= pccoe_e($rec[1]) ?>">
                  <div class="ratio ratio-16x9 bg-white">
                    <img alt="<?= pccoe_e($rec[1]) ?>" class="w-100 h-100 object-fit-contain p-1" loading="lazy" decoding="async" src="<?= pccoe_e($rec[0]) ?>">
                  </div>
                </div>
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
