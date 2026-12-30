<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Consultancy Work | PCCOE Information Technology';
$pageDescription = 'Consultancy Work - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Consultancy Work, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Consultancy Work';
$breadcrumbs = ['Research', 'Consultancy Work'];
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
              <i class="fa-solid fa-briefcase" aria-hidden="true"></i> consultancy work
            </h2>
          </div>
          <div class="content-card-body">
            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0">
                <thead>
                  <tr>
                    <th scope="col">Name of the Faculty</th>
                    <th scope="col">Project Title</th>
                    <th scope="col">Project Type Research/ Consultancy</th>
                    <th scope="col">Funding Agency</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Duration</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Mr. R. S. Vadali</td>
                    <td>Assistance for Remote Services and Information Security</td>
                    <td>Consultancy</td>
                    <td>GTS Techno-soft pvt ltd.</td>
                    <td>1,10,000/-</td>
                    <td>1 year (2015- 2016)</td>
                  </tr>
                  <tr>
                    <td>Mr. R. S. Vadali</td>
                    <td>or Setting up wireless Lab</td>
                    <td>Consultancy</td>
                    <td>GTS Techno-soft pvt ltd.</td>
                    <td>1,12,500/-</td>
                    <td>1 year (2017- 2018)</td>
                  </tr>
                  <tr>
                    <td>Dr. N. J.Uke</td>
                    <td>Paper setting for Government of Maharashtra</td>
                    <td>Consultancy</td>
                    <td>Government of Maharashtra</td>
                    <td>6,000/-</td>
                    <td>3 Days (2016- 2017)</td>
                  </tr>
                  <tr>
                    <td>Dr. S. D.Thepade Mr. S. R. Jadhav</td>
                    <td>Syllabus setting for WebTek Labs Pvt.Ltd</td>
                    <td>Consultancy</td>
                    <td>WebTek Labs Pvt.Ltd</td>
                    <td>28,980/-</td>
                    <td>6 Months (2016- 2017)</td>
                  </tr>
                  <tr>
                    <td>Dr. S. D. Thepade Dr. N. J. Uke</td>
                    <td>8th Post Graduate Conference for Information Technology iPGCON-2017</td>
                    <td>Research Conference</td>
                    <td>SPPU, Pune</td>
                    <td>1,45,236/-</td>
                    <td>1 day (2016- 2017)</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
