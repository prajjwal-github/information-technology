<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Research Funding | PCCOE Information Technology';
$pageDescription = 'Research Funding - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Research Funding, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Research Funding';
$breadcrumbs = ['Research', 'Research Funding'];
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
              <i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i> research grants
            </h2>
          </div>
          <div class="content-card-body d-flex flex-column gap-4">
            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0 text-center">
                <thead>
                  <tr>
                    <th scope="col">Sr.No.</th>
                    <th scope="col">Faculty name</th>
                    <th scope="col">Project title/ Support for Activity</th>
                    <th scope="col">Amount (Lacs)</th>
                    <th scope="col">Outcomes of the Project</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td colspan="5" class="bg-navy-wash fw-bold text-navy-dark">Academic Year 2025-26</td>
                  </tr>
                  <tr>
                    <td>1.</td>
                    <td>
                      <p class="mb-1">Dr. Jayashree Katti</p>
                      <p class="mb-0">Ms. Sapana Kolambe</p>
                    </td>
                    <td>Sustainable Fertilizer Usage Optimizer for Higher Yield</td>
                    <td>1,50,000/- (Seed Jidnyasa Scheme)</td>
                    <td>Fertilizer Optimizer</td>
                  </tr>
                  <tr>
                    <td colspan="5" class="bg-navy-wash fw-bold text-navy-dark">Academic Year 2024-25</td>
                  </tr>
                  <tr>
                    <td>1.</td>
                    <td>Dr. Rajesh N. Phursule</td>
                    <td>Smart Safety Helmet for working personnel in the Construction Industry</td>
                    <td>1,41,795</td>
                    <td>Smart Helmet</td>
                  </tr>
                  <tr>
                    <td>2.</td>
                    <td>Dr. Jaya H. Dewan</td>
                    <td>Securing Cyber Physical Space from Biometric Presentation Attacks with Improved Features using Machine Learning and Deep Learning</td>
                    <td>3,00,000</td>
                    <td>Securing Cyber Physical Space from Biometric Presentation Attacks</td>
                  </tr>
                  <tr>
                    <td>3.</td>
                    <td>
                      <p class="mb-1">Mrs. Babita R. Jane</p>
                      <p class="mb-0">Mrs. Tanuja Patankar</p>
                    </td>
                    <td>Real-Time video-based sign language conversion to text with spatial-temporal characteristics by using deep learning techniques.</td>
                    <td>1,24,000</td>
                    <td>Video-based sign language conversion</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0 text-center">
                <thead>
                  <tr>
                    <th scope="col">Sr.No</th>
                    <th scope="col">Name of Project</th>
                    <th scope="col">Name of faculty</th>
                    <th scope="col">Amount Sanctioned</th>
                    <th scope="col">Year</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1.</td>
                    <td>Development of 3D Concrete Printed Full Scale Civil Engineering Structure using Gantry Frame Mechanism</td>
                    <td>Dr D S Lal, Dr R N Phursule, Mr. Manish Narkhede</td>
                    <td>4,99,150/- (SIRO)</td>
                    <td>2022-23</td>
                  </tr>
                  <tr>
                    <td>2.</td>
                    <td>A Smart Assistance to mango Cultivator: Intelligent Stick to predict Mango Ripness for Plucking</td>
                    <td>Mrs. Mukta Jamage, Ms. Anita Devkar, Dr Sonali Patil</td>
                    <td>2,00,000/- (Jidnyasa Fellowship)</td>
                    <td>2022-23</td>
                  </tr>
                  <tr>
                    <td>3.</td>
                    <td>Development and Optimization of 3 D Concrete Printer with Digital Twinning Operation from Mixing to Printing</td>
                    <td>Dr D S Lal, Dr Rajesh N Phursule, Mr Manish Narkhede</td>
                    <td>7,20,000/- ( Dassault Systemes, La Fondation)</td>
                    <td>2021-22</td>
                  </tr>
                  <tr>
                    <td>4.</td>
                    <td>Analysis of Surveillance Videos for Event Detection and Alarming System</td>
                    <td>Dr. S. D. Thepade, Mrs. J.H.Dewan</td>
                    <td>1,00,000/-</td>
                    <td>2016-18</td>
                  </tr>
                  <tr>
                    <td>5.</td>
                    <td>Data mining classification using ensemble of classification &amp; fuzzy logic</td>
                    <td>Mrs. V. C. Kulloli, Mr. V. D. Katkar</td>
                    <td>37,000/-</td>
                    <td>2014-16</td>
                  </tr>
                  <tr>
                    <td>6.</td>
                    <td>Effective information retrieval system</td>
                    <td>Ms. A. N. Chaudhari</td>
                    <td>75,000/-</td>
                    <td>2013-15</td>
                  </tr>
                  <tr>
                    <td>7.</td>
                    <td>Mining classification rules from database from ANN</td>
                    <td>Dr. S.V. Shinde</td>
                    <td>1,00,000/-</td>
                    <td>2011-13</td>
                  </tr>
                  <tr>
                    <td>8.</td>
                    <td>Wavelet transform</td>
                    <td>Mrs. J. S. Kulkarni</td>
                    <td>1,25,000/-</td>
                    <td>2011-13</td>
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
