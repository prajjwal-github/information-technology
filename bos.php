<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Board of Studies | PCCOE Information Technology';
$pageDescription = 'Board of Studies - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Board of Studies, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Board of Studies';
$breadcrumbs = ['About us', 'Board of Studies'];
$sidebarSection = 'about';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="About Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <!-- BOS Members Table (#10) -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users-rectangle" aria-hidden="true"></i> Board Of Studies
            </h2>
            <span class="content-card-badge">29 Members</span>
          </div>
          <div class="content-card-body">
            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0" id="bosTable">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">SN</th>
                    <th scope="col">Category</th>
                    <th scope="col">Name</th>
                    <th scope="col">Nominated by</th>
                    <th scope="col">Designation</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><th scope="row" class="text-center">1</th><td>Head of the Department</td><td class="fw-semibold text-navy-dark">Dr. Jayashree V. Katti</td><td>Ex-officio</td><td><span class="badge bg-gold-soft border">Chairman</span></td></tr>
                  <tr><th scope="row" class="text-center">2</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Roshani Y. Raut</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">3</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Rajesh N. Phursule</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">4</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Harsha Bhute</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">5</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Jaya H. Dewan</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">6</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mr. Ramkrishna S. Vadali</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">7</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Rohini G. Pise</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">8</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Tanuja S. Patankar</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">9</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Babita R. Jane</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">10</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Ashvini C. Ladekar</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">11</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Gulbakshee J. Dharmale</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">12</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Mukta Jamage</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">13</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Radha Deoghare</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">14</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Alpana Borse</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">15</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Sphurti Deshmukh</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">16</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Shradha Tawade</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">17</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mr. Rohit Tate</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">18</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Ms. Rakhi Pagar</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">19</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mrs. Madhuri Kethari</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">20</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Mr. Ravindra P. Aher</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">21</th><td>Faculty Member</td><td class="fw-semibold text-navy-dark">Dr. Maya Bembde</td><td>Ex-officio</td><td>Member</td></tr>
                  <tr><th scope="row" class="text-center">22</th><td>Expert from Academia</td><td class="fw-semibold text-navy-dark">Dr. Vahida Z. Attar, Dean School of Computational Sciences, COEP Technological University, Pune</td><td>Academic Council (AC)</td><td>Subject Expert</td></tr>
                  <tr><th scope="row" class="text-center">23</th><td>Expert from Academia</td><td class="fw-semibold text-navy-dark">Dr. Ritu Tiwari, Professor Indian Institute of Information Technology, Pune</td><td>Academic Council (AC)</td><td>Subject Expert</td></tr>
                  <tr><th scope="row" class="text-center">24</th><td>Expert</td><td class="fw-semibold text-navy-dark">Dr. Uday Khedkar, Professor, Indian Institute of Technology Bombay</td><td>Vice-Chancellor, Savitribai Phule Pune University</td><td>One expert nominated by the Vice-Chancellor</td></tr>
                  <tr><th scope="row" class="text-center">25</th><td>Representative from Industry</td><td class="fw-semibold text-navy-dark">Mr. Ajay Deshpande, Sr Director, Icertis Solutions Pvt Ltd., Angel Investor, SucSEED Venture Partners, Pune</td><td>Director</td><td>Representative from industry/ corporate sector/ allied areas nominated by the Director</td></tr>
                  <tr><th scope="row" class="text-center">26</th><td>Representative from Industry</td><td class="fw-semibold text-navy-dark">Dr. Surekha Deshmukh, IEEE Pune Chair, Domain Consultant, Tata Consultancy Services</td><td>Director</td><td>Representative from industry/ corporate sector/ allied areas nominated by the Director</td></tr>
                  <tr><th scope="row" class="text-center">27</th><td>College alumni</td><td class="fw-semibold text-navy-dark">Denis Thomas , Head of Global Strategy, Redington Limited, Pune</td><td>Director</td><td>One College alumni nominated by the Director</td></tr>
                  <tr><th scope="row" class="text-center">28</th><td>Invitee (Expert from Industry)</td><td class="fw-semibold text-navy-dark">Dr. Abhijat Vichare, Consultant, Compilers and system software</td><td>Director</td><td>Nominated by Director</td></tr>
                  <tr><th scope="row" class="text-center">29</th><td>Invitee (Expert from Industry)</td><td class="fw-semibold text-navy-dark">Mr. Mahesh Alimchandani, Director - Connected Products, Cognizant</td><td>Director</td><td>Nominated by Director</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Minutes of Meeting (#12 Compact PDF Download Grid) -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Board of Studies
            </h2>
            <span class="content-card-badge">Minutes of Meeting (12 PDFs)</span>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
              <?php for ($i = 12; $i >= 1; $i--): ?>
                <div class="col">
                  <a class="pdf-card h-100" href="assets/pdf/bos-mom-<?= $i ?>.pdf" rel="noopener noreferrer" target="_blank">
                    <div class="pdf-card-left">
                      <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                      <span class="pdf-title">Minutes Of Meeting - <?= $i ?></span>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                </div>
              <?php endfor; ?>
            </div>
          </div>
        </section>

        <!-- Notes & Functions (#35) -->
        <div class="row g-4">
          <div class="col-md-6">
            <section class="content-card h-100">
              <div class="content-card-header">
                <h2 class="content-card-title"><i class="fa-solid fa-note-sticky" aria-hidden="true"></i> Notes</h2>
              </div>
              <div class="content-card-body">
                <ol class="mb-0 ps-3 small text-secondary lh-relaxed">
                  <li class="mb-2">The term of nominated Members shall be three years, from AY 2023-24 to AY 2025-26.</li>
                  <li class="mb-2">Chairman shall convene a meeting of the Board of Studies at least once every six months.</li>
                  <li class="mb-2">The Chairman may invite any Faculty Member or Experts from outside to participate/advise on specific issues.</li>
                  <li class="mb-0">Invitees will not have voting power in case of any critical decision-making.</li>
                </ol>
              </div>
            </section>
          </div>
          <div class="col-md-6">
            <section class="content-card h-100">
              <div class="content-card-header">
                <h2 class="content-card-title"><i class="fa-solid fa-gears" aria-hidden="true"></i> Functions of PCCoE Board of Studies</h2>
              </div>
              <div class="content-card-body">
                <p class="fw-bold text-navy mb-2">The Board of Studies shall recommend the following to the Academic Council:</p>
                <ol class="mb-0 ps-3 small text-secondary lh-relaxed">
                  <li class="mb-2">Courses of studies.</li>
                  <li class="mb-2">Measures for the improvement of the standards of teaching and research.</li>
                  <li class="mb-0">Any other academic matter.</li>
                </ol>
              </div>
            </section>
          </div>
        </div>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
