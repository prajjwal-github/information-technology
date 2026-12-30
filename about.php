<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'About Department | PCCOE Information Technology';
$pageDescription = 'About Department - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'About Department, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'About Department';
$breadcrumbs = ['About us', 'About Department'];
$sidebarSection = 'about';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="About Us Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <article class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-building-columns" aria-hidden="true"></i> ABOUT DEPARTMENT</h2>
            <span class="content-card-badge">Since 2001</span>
          </div>
          <div class="content-card-body">
            <p class="lead-paragraph lh-relaxed">
              <strong>Information Technology</strong> Course, initiated in 2001 with a vision to develop high quality Information Technology professional through Quality Education and dedicated faculty, now aspires to become a front-runner in the western region in preparing Information Technology Engineers with academic excellence and research skills empowering their roles in technology and society. The Information Technology Department has well established state of the art computer laboratories and class rooms equipped with modern teaching aids and computing facilities. It is a measure of its success that in a short span of time, the institution gives out a promise of attaining excellence and keeping abreast of latest technological developments around, for utility thereon.
            </p>
            <p class="lead-paragraph lh-relaxed mb-0">
              Department has the competent Faculty and dedicated Staff do work hard to groom the technical and overall personality of students through meticulously planned, outcome based curriculum delivery with co-curricular and extra-curricular enjoyable learning activities.
            </p>
          </div>
        </article>

        <article class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-list-check" aria-hidden="true"></i> OVERVIEW OF THE DEPARTMENT</h2>
            <span class="content-card-badge">DTE Code: 6175</span>
          </div>
          <div class="content-card-body">
            <h3 class="h6 fw-bold text-navy-dark mb-3">
              <i class="fa-solid fa-chevron-circle-right text-primary me-2" aria-hidden="true"></i> Year of Establishment
            </h3>
            <div class="table-responsive pccoe-table-wrap mb-4">
              <table class="table table-bordered align-middle pccoe-table mb-0">
                <tbody>
                  <tr>
                    <th scope="row" class="fw-semibold text-navy-dark">UG</th>
                    <td>2019 (Intake: 120)</td>
                  </tr>
                  <tr>
                    <th scope="row" class="fw-semibold text-navy-dark">PG (M. Tech. IT)</th>
                    <td>2020 (Intake : 24)</td>
                  </tr>
                  <tr>
                    <th scope="row" class="fw-semibold text-navy-dark">PG (M. Tech. AI-DS)</th>
                    <td>2022 (Intake : 18)</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="bg-light p-3 rounded-3 border h-100">
                  <h3 class="h6 fw-bold text-navy-dark mb-2">
                    <i class="fa-solid fa-chevron-circle-right text-primary me-1" aria-hidden="true"></i> DTE Code
                  </h3>
                  <ul class="spec-list mb-0">
                    <li class="spec-item"><i class="fa-solid fa-id-card" aria-hidden="true"></i> <span><strong>6175</strong></span></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="bg-light p-3 rounded-3 border h-100">
                  <h3 class="h6 fw-bold text-navy-dark mb-2">
                    <i class="fa-solid fa-chevron-circle-right text-primary me-1" aria-hidden="true"></i> Affiliated to
                  </h3>
                  <ul class="spec-list mb-0">
                    <li class="spec-item"><i class="fa-solid fa-university" aria-hidden="true"></i> <span>Savitribai Phule Pune University, Pune.</span></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </article>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
