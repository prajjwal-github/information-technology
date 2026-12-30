<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Events Conducted | PCCOE Information Technology';
$pageDescription = 'Events Conducted - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Events Conducted, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Events Conducted';
$breadcrumbs = ['Student Corner', 'Events Conducted'];
$sidebarSection = 'student';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Student Corner Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Events Conducted
            </h2>
          </div>
          <div class="content-card-body">
            <div class="accordion pccoe-accordion" id="pdcAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="pdcHeading1">
                  <button aria-controls="pdcCollapse1" aria-expanded="true" class="accordion-button" data-bs-target="#pdcCollapse1" data-bs-toggle="collapse" type="button">
                    Guidance Session on Career Pathways Through Government Examinations
                  </button>
                </h3>
                <div aria-labelledby="pdcHeading1" class="accordion-collapse collapse show" data-bs-parent="#pdcAccordion" id="pdcCollapse1">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2026/pdc/events-conducted-collage.webp" data-lightbox-caption="Guidance Session on Career Pathways Through Government Examinations" tabindex="0" role="button" aria-label="View Guidance Session on Career Pathways Through Government Examinations">
                      <img alt="Guidance Session on Career Pathways Through Government Examinations" loading="lazy" decoding="async" src="assets/images/2026/pdc/events-conducted-collage.webp">
                    </figure>
                    <p class="mb-0 text-secondary lh-relaxed">
                      <strong>Date of the event:</strong> 25/08/2026<br>
                      <strong>No. of student participants:</strong> 31<br>
                      <strong>Speaker Name:</strong>Mr. Hrishikesh Dani, B.Tech. (VNIT Nagpur), Income Tax Support Officer; SSC CGL Qualifier (2024 &amp; 2025); UPSC Civil Services Preliminary Examination 2025; 97 Percentile in MHT-CET LLB<br><br>
                      <strong>Objective:</strong> To create awareness about career opportunities through government competitive examinations and guide students on systematic and effective preparation for examinations such as UPSC, MPSC, SSC CGL and other competitive examinations.<br>
                      <strong>Benefit:</strong> Participants gained awareness of various government examination pathways, career opportunities, preparation strategies, time management, consistency and effective self-study practices.
                    </p>
                    <p class="mb-0 text-secondary lh-relaxed">
                      The Higher Education and Competitive Exam Cell (Vijigisha), Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune organized a guidance session on “Career Pathways Through Government Examinations” on 25 August 2026. The session focused on creating awareness among students about various government competitive examinations and providing practical guidance for systematic and effective preparation. The resource person, Mr. Hrishikesh Dani, shared his personal experiences and practical insights from his competitive examination journey, including UPSC, SSC CGL and other examinations. The session covered different government examination pathways, career opportunities, preparation planning, time management, consistency and smart examination strategies. An interactive Q&amp;A session was also conducted, enabling students to clarify their doubts regarding competitive examinations, preparation strategies and career options. The session motivated students to explore government examinations as a potential career pathway and emphasized the importance of early planning, disciplined preparation and consistent self-study.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="pdcHeading2">
                  <button aria-controls="pdcCollapse2" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#pdcCollapse2" data-bs-toggle="collapse" type="button">
                    Expert Talk on Technology Readiness Level (TRL), Manufacturing Readiness Level (MRL), Innovation Readiness Level (IRL), IP Commercialization and Technology Transfer
                  </button>
                </h3>
                <div aria-labelledby="pdcHeading2" class="accordion-collapse collapse" data-bs-parent="#pdcAccordion" id="pdcCollapse2">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <p class="mb-0 text-secondary lh-relaxed">
                      <strong>Program Theme:</strong> Innovation &amp; Design Thinking<br>
                      <strong>Start Date:</strong> 25/02/2026<br>
                      <strong>Student Participants:</strong> 40 + 2 Faculty<br>
                      <strong>Coordinator:</strong> Mrs. Mukta Jamage
                    </p>
                    <p class="mb-0 text-secondary lh-relaxed">
                      An expert talk was organized by the Institution’s Innovation Council (IIC) to introduce students and faculty to important frameworks used in transforming research ideas into real-world innovations. Session delivered by Dr. Rajesh Phursule, Associate dean SDW, author of 2 books, received 4 patet grant, research funding of 7.2 Lakhs from LA Fondation Dassault Systemes , 5 Lac rupees for Development of 3D Concrete Printed Full by SIRO. The session focused on understanding different readiness levels in research and innovation, along with the processes involved in intellectual property commercialization and technology transfer. The talk helped participants learn how innovative ideas move from the laboratory stage to market-ready technologies and successful startup ventures.
                    </p>
                    <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2026/pdc/expert-talk-on-innovation-development-trl.webp" data-lightbox-caption="Expert Talk on Technology Readiness Level (TRL), Manufacturing Readiness Level (MRL), Innovation Readiness Level (IRL), IP Commercialization and Technology Transfer" tabindex="0" role="button" aria-label="View Expert Talk collage">
                      <img alt="Expert Talk on Technology Readiness Level (TRL), Manufacturing Readiness Level (MRL), Innovation Readiness Level (IRL), IP Commercialization and Technology Transfer" loading="lazy" decoding="async" src="assets/images/2026/pdc/expert-talk-on-innovation-development-trl.webp">
                    </figure>
                  </div>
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
