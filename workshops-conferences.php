<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Workshops Conferences | PCCOE Information Technology';
$pageDescription = 'Workshops Conferences - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Workshops Conferences, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Workshops Conferences';
$breadcrumbs = ['Research', 'Workshops Conferences'];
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
              <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i> Workshops &amp; confereances
            </h2>
          </div>
          <div class="content-card-body">
            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0">
                <thead>
                  <tr>
                    <th scope="col">Sr.No</th>
                    <th scope="col">Activity Title/Description</th>
                    <th scope="col">Resource Person(s)</th>
                    <th scope="col">Date (DD/MM/YYYY)</th>
                    <th scope="col">Audience Count</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>AICTE-ISTE sponsored Six Days Induction / Refresher Program on “3D Interaction Design using AR-VR”</td>
                    <td>Eminent Professors from IITs, NITs, Research Organizations and Technocrats from Industries</td>
                    <td>23 to 29/12/2021</td>
                    <td>60</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>Machine Learning using AWS</td>
                    <td>"Mr. Sumit Khandelwal Mr. Atul B. Kathole"</td>
                    <td>14 &amp; 21 08/2021</td>
                    <td>55</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>How to Write a Research Paper</td>
                    <td>Dr. Roshani Raut</td>
                    <td>16/08/2021</td>
                    <td>90</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>A Case Study on ML</td>
                    <td>Mrs. Ashvini C. Ladekar</td>
                    <td>18/08/2021</td>
                    <td>46</td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td>Blockchain Technology Implementation using Ethereum”</td>
                    <td>Dr. Sonali D. Patil</td>
                    <td>25/08/2021</td>
                    <td>20</td>
                  </tr>
                  <tr>
                    <td>6</td>
                    <td>Two Week Technical Bootcamp on Emering Technology</td>
                    <td>IT Faculties</td>
                    <td>09/08/2021 to 26/08/2021</td>
                    <td>70</td>
                  </tr>
                  <tr>
                    <td>7</td>
                    <td>Get Set Git (GitHub Workshop)</td>
                    <td>Mr. Sahil Hemnani</td>
                    <td>19/10/2021</td>
                    <td>121</td>
                  </tr>
                  <tr>
                    <td>8</td>
                    <td>National Level --Praxis Event</td>
                    <td>IEEE Pune Section Execom Memebrs and Industry Person</td>
                    <td>26/10/2021 to 01/11/2021 and 08/11/2021 to 10/11/2021</td>
                    <td>589</td>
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
