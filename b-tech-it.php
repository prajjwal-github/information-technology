<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'B.Tech Information Technology | PCCOE Information Technology';
$pageDescription = 'B.Tech Information Technology - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'B.Tech Information Technology, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'B.Tech Information Technology';
$breadcrumbs = ['Academics', 'B.Tech Information Technology'];
$sidebarSection = 'academics';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Academics Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-user-graduate" aria-hidden="true"></i> B-tech academic coordinator Team
            </h2>
          </div>
          <div class="content-card-body">
            <!-- #18 Coordinator Split Desk -->
            <div class="hod-profile-layout mb-4">
              <article class="coordinator-profile-card hod-portrait-card text-center">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/common/faculty-profile/faculty-rajesh-phursule.jpg" alt="B.Tech Information Technology" loading="lazy" decoding="async">
                </div>
                <h3 class="faculty-card-name">Dr. Rajesh Phursule</h3>
                <div class="faculty-card-desig">Overall Academic Coordinator</div>
              </article>
              <div class="profile-message">
                <p class="lh-loose text-secondary mb-3">
                  Information Technology Course started in the academic year 2001-02 with a vision to develop high quality Information Technology professionals through Quality Education and dedicated faculty. The Information Technology Department has well established state of the art computer laboratories and class rooms equipped with modern teaching aids and computing facilities. It is a measure of its success that in a short span of time, the institution gives out a promise of attaining excellence and keeping abreast of latest technological developments around, for utility thereon.
                </p>
                <p class="lh-loose text-secondary mb-0">
                  Department has the competent Faculty and dedicated Staff do work hard to groom the technical and overall personality of students through meticulously planned, outcome based curriculum delivery with co-curricular and extra-curricular enjoyable learning activities.
                </p>
              </div>
            </div>

            <!-- #11 Year Coordinators Grid -->
            <div class="row row-cols-1 row-cols-md-3 g-3">
              <div class="col">
                <article class="faculty-card h-100">
                  <div class="faculty-avatar-box">
                    <img alt="B.Tech Information Technology" class="faculty-avatar-img" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-madhuri-kethari.jpg">
                  </div>
                  <h3 class="faculty-card-name">Mrs. Madhuri Kethari</h3>
                  <div class="faculty-card-desig mb-0">B. Tech. Coordinator</div>
                </article>
              </div>
              <div class="col">
                <article class="faculty-card h-100">
                  <div class="faculty-avatar-box">
                    <img alt="B.Tech Information Technology" class="faculty-avatar-img" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-sapana-kolambe.jpg">
                  </div>
                  <h3 class="faculty-card-name">Mrs. Sapana Kolambe</h3>
                  <div class="faculty-card-desig mb-0">TY Coordinator</div>
                </article>
              </div>
              <div class="col">
                <article class="faculty-card h-100">
                  <div class="faculty-avatar-box">
                    <img alt="B.Tech Information Technology" class="faculty-avatar-img" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-rakhi-pagar.jpg">
                  </div>
                  <h3 class="faculty-card-name">Ms. Rakhi Pagar</h3>
                  <div class="faculty-card-desig mb-0">SY Coordinator</div>
                </article>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-building-columns" aria-hidden="true"></i> Department Overview
            </h2>
            <span class="content-card-badge">DTE CODE: 6175</span>
          </div>
          <div class="content-card-body">
            <h3 class="h6 fw-bold text-navy-dark mb-3">Year of Establishment</h3>
            <div class="table-responsive pccoe-table-wrap mb-3">
              <table class="table table-bordered align-middle pccoe-table mb-0">
                <thead>
                  <tr>
                    <th scope="col">UG (Year)</th>
                    <th scope="col">Intake</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>2001</td>
                    <td>60</td>
                  </tr>
                  <tr>
                    <td>2019</td>
                    <td>120</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p class="fw-bold text-navy-dark mb-0">
              DTE CODE: 6175<br>
              Affiliated to: Savitribai Phule Pune University, Pune.
            </p>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
