<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Research Coordinator Desk | PCCOE Information Technology';
$pageDescription = 'Research Coordinator Desk - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Research Coordinator Desk, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Research Coordinator Desk';
$breadcrumbs = ['Research', 'Research Coordinator Desk'];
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
              <i class="fa-solid fa-flask" aria-hidden="true"></i> Research Coordinator Desk
            </h2>
            <span class="content-card-badge">R&amp;D Coordinator</span>
          </div>
          <div class="content-card-body">
            <!-- #18 Coordinator Split Profile Layout -->
            <div class="hod-profile-layout mb-0">
              <article class="coordinator-profile-card hod-portrait-card text-center">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/common/faculty-profile/faculty-rohini-pise.jpg" alt="Research Coordinator Desk" loading="lazy" decoding="async">
                </div>
                <h3 class="faculty-card-name">Dr. Rohini Pise</h3>
                <div class="faculty-card-desig">Research Coordinator</div>
                <div class="small text-muted mb-2">(Assistant Professor)</div>
                <div class="coordinator-contact-box">
                  <div class="coordinator-contact-row">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <div><a href="mailto:rohini.pise@pccoepune.org" class="text-decoration-none fw-semibold text-navy-dark">Email: rohini.pise@pccoepune.org</a></div>
                  </div>
                </div>
              </article>
              <div class="profile-message">
                <p class="lh-loose text-secondary mb-0">As the Research &amp; Development  (R&amp;D) Coordinator of the Department of Information Technology, I am pleased to introduce you to the vibrant R&amp;D  ecosystem within our department.<br>
			  In today’s rapidly evolving world, research and development have become foundational across all professional domains. Emerging technologies such as Artificial Intelligence, Machine Learning, Blockchain, Cyber Security and Computer Vision are reshaping every sector of society. Recognizing the immense creative potential of our students, we as faculty take it upon ourselves to nurture and guide them through a variety of R&amp;I initiatives.<br>
			  Our department is committed to fostering research aptitude and innovative thinking among students by organizing focused activities under the R&amp;D cell. The department hosts multiple Research Clusters that foster collaboration between students and faculty  with shared research interests. These research clusters regularly conduct workshops, hands-on training sessions, and technical programs to ensure continuous skill enhancement and exposure to emerging trends.</p>
              </div>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
