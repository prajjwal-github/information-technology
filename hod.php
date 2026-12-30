<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'HOD Desk | PCCOE Information Technology';
$pageDescription = 'HOD Desk - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'HOD Desk, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'HOD Desk';
$breadcrumbs = ['About us', 'HOD Desk'];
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
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-user-tie" aria-hidden="true"></i> MESSAGE FROM HONORABLE HOD
            </h2>
            <span class="content-card-badge">Head of Department</span>
          </div>
          <div class="content-card-body">
            <!-- #18 HOD Split Profile Layout -->
            <div class="hod-profile-layout mb-0">
              <article class="coordinator-profile-card hod-portrait-card text-center">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/common/hod/faculty-jayashree-katti.jpg" alt="HOD Desk" loading="lazy" decoding="async">
                </div>
                <h3 class="faculty-card-name">Dr. Jayashree V. Katti</h3>
                <div class="faculty-card-desig">Head of IT Department</div>
              </article>
              <div class="profile-message">
                <p class="lh-loose text-secondary mb-0">
                  The Department of Information Technology at Pimpri Chinchwad College of Engineering (PCCoE) focuses on producing globally competent IT professionals. The department emphasizes quality education, research, and innovation. It offers excellent resources to address technological needs, including highly qualified faculty and state-of-the-art infrastructure. Emphasizing a student-centric approach, the department fosters overall personality development through diverse co-curricular and extracurricular activities under reputed professional chapters and clubs. It fosters industry-academia collaboration, preparing students for emerging technologies like ARVR, Deep Learning, IoT, and cloud computing. The department also contributes to societal development through initiatives aligned with Sustainable Development Goals. With a strong focus on excellence, the IT department ensures students are equipped to address real-world challenges and excel in their careers.
                </p>
              </div>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
