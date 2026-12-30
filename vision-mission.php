<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Vision and Mission | PCCOE Information Technology';
$pageDescription = 'Vision and Mission - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Vision and Mission, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Vision and Mission';
$breadcrumbs = ['About us', 'Vision and Mission'];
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

        <!-- Vision Card -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-eye" aria-hidden="true"></i> Vision
            </h2>
            <span class="content-card-badge">Department Vision</span>
          </div>
          <div class="content-card-body">
            <div class="pccoe-outcome-card">
              <div class="pccoe-outcome-item">
                <span class="pccoe-outcome-code">Vision</span>
                <div class="pccoe-outcome-body">
                  To become a front-runner in the western region in preparing Information Technology engineers with academic excellence and research skills empowering their roles in technology and society.
                  <br><br>
                  माहिती तंत्रज्ञान अभियंते शैक्षणिक उत्कृष्टता आणि संशोधन कौशल्यांसह तंत्रज्ञान आणि समाजातील त्यांच्या भूमिकांना सक्षम बनविण्यात पश्चिमेकडील प्रदेशात आघाडीवर बनणे.
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Mission Card (#23 Single-Border Outcome List) -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-bullseye" aria-hidden="true"></i> Mission
            </h2>
            <span class="content-card-badge">4 Core Statements</span>
          </div>
          <div class="content-card-body">
            <div class="pccoe-outcome-card">
              <div class="pccoe-outcome-item">
                <span class="pccoe-outcome-code">M1</span>
                <div class="pccoe-outcome-body">
                  To equip students with the skills and knowledge through a dynamic learning environment<br>
                  गतिशील शिक्षण वातावरणाद्वारे विद्यार्थ्यांना कौशल्ये आणि ज्ञानाने सुसज्ज करणे
                </div>
              </div>
              <div class="pccoe-outcome-item">
                <span class="pccoe-outcome-code">M2</span>
                <div class="pccoe-outcome-body">
                  To collaborate with industries to nurture proficient Information Technology Engineers<br>
                  प्रवीण माहिती तंत्रज्ञान अभियंता तयार करण्यासाठी उद्योगांशी सहयोग करणे
                </div>
              </div>
              <div class="pccoe-outcome-item">
                <span class="pccoe-outcome-code">M3</span>
                <div class="pccoe-outcome-body">
                  To cultivate a spirit of research, innovation, and entrepreneurship to address community and business challenges.<br>
                  समुदाय आणि व्यावसायिक आव्हानांना तोंड देण्यासाठी संशोधन, नवकल्पना आणि उद्योजकतेची भावना जोपासणे
                </div>
              </div>
              <div class="pccoe-outcome-item">
                <span class="pccoe-outcome-code">M4</span>
                <div class="pccoe-outcome-body">
                  To imbibe work ethics and leadership skills through co-curricular and extracurricular activities.<br>
                  सह-अभ्यासक्रम आणि अतिरिक्त क्रियाकलापांद्वारे कार्य नैतिकता आणि नेतृत्व कौशल्ये आत्मसात करणे.
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
