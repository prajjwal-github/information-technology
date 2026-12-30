<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Workshops | PCCOE Information Technology';
$pageDescription = 'Workshops - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Workshops, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Workshops';
$breadcrumbs = ['Activities', 'Workshops'];
$sidebarSection = 'activities';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Activities Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-laptop-code" aria-hidden="true"></i> Workshops
            </h2>
          </div>
          <div class="content-card-body">
            <div class="section-toggle-toolbar" data-acc-toolbar="#workshopsAccordion">
              <div class="section-toggle-info">
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                <span>Department Workshop Reports</span>
              </div>
              <div class="section-toggle-actions">
                <button type="button" class="section-toggle-btn" data-acc-action="expand"><i class="fa-solid fa-angles-down" aria-hidden="true"></i> Expand All</button>
                <button type="button" class="section-toggle-btn" data-acc-action="collapse"><i class="fa-solid fa-angles-up" aria-hidden="true"></i> Collapse All</button>
              </div>
            </div>

            <div class="accordion pccoe-accordion" id="workshopsAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="wsHeading1">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#wsCollapse1" aria-expanded="true" aria-controls="wsCollapse1">
                    PBL Orientation and Front End Workshop for Second Year B. Tech Students
                  </button>
                </h3>
                <div id="wsCollapse1" class="accordion-collapse collapse show" aria-labelledby="wsHeading1" data-bs-parent="#workshopsAccordion">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <p class="lh-loose text-secondary mb-0">
                      The Information Technology department recently conducted a successful orientation session on <strong>Project Based Learning (PBL) and a workshop on Front-End development on May 09, 2023.</strong>
                      The session was aimed at equipping participants with the necessary skills and knowledge to engage in project-based learning in the field of Information Technology. The workshop focused on the practical application of front-end development techniques and tools to develop user-friendly websites and applications.
                      Overall, the PBL orientation session and Front-End development workshop were a resounding success and demonstrated the department's commitment to empowering individuals with the necessary skills and knowledge to thrive in the digital age.
                    </p>
                    <div class="small text-secondary d-flex flex-column gap-1">
                      <div><strong>Date &amp; Day:</strong> 09 May 2023 / Tuesday</div>
                      <div><strong>Timing:</strong> 12:30 PM to 3:30 PM</div>
                      <div><strong>Name of the Speaker:</strong> Mr. Madhukrishna Nipankar and Mr. Prathamesh Patil</div>
                    </div>
                    <p class="small fst-italic text-muted mb-0">Here are some of the Glimpses:</p>
                    <div class="row row-cols-1 row-cols-sm-2 g-3">
                      <div class="col">
                        <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/2023/workshops/front-end-workshop-01.jpg" data-lightbox-caption="Front End Workshop" tabindex="0" role="button" aria-label="View Front End Workshop photo 1">
                          <div class="aiml-gallery-thumb">
                            <img src="assets/images/2023/workshops/front-end-workshop-01.jpg" alt="Front End Workshop" loading="lazy" decoding="async">
                            <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                          </div>
                        </figure>
                      </div>
                      <div class="col">
                        <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/2023/workshops/front-end-workshop-02.jpg" data-lightbox-caption="Front End Workshop" tabindex="0" role="button" aria-label="View Front End Workshop photo 2">
                          <div class="aiml-gallery-thumb">
                            <img src="assets/images/2023/workshops/front-end-workshop-02.jpg" alt="Front End Workshop" loading="lazy" decoding="async">
                            <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                          </div>
                        </figure>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <h3 class="accordion-header" id="wsHeading2">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#wsCollapse2" aria-expanded="false" aria-controls="wsCollapse2">
                    Three - Days Workshop on <em>“Model Building Using Deep Learning”</em> under SIG AI-ML
                  </button>
                </h3>
                <div id="wsCollapse2" class="accordion-collapse collapse" aria-labelledby="wsHeading2" data-bs-parent="#workshopsAccordion">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <p class="lh-loose text-secondary mb-0">
                      Department of Information Technology organized an offline 3 days workshop on <strong>“Model Building Using Deep Learning”</strong> freely for PCCOE college students of all streams.The workshop aimed at imparting knowledge and training on the fundamentals of interdisciplinary field of deep learning with its different aspects and applications. The main objective was to make the participants familiar with basics python programming, deep learning fundamentals, and hands on building the deep learning model using <strong>ANN</strong> and <strong>CNN</strong>. Total 30 participants registered for the workshop from different streams.
                    </p>
                    <div class="small text-secondary d-flex flex-column gap-1">
                      <div><strong>Date &amp; Day:</strong> 23rd ,24th&amp; 25th March 2023 /Thursday, Friday &amp; Saturday</div>
                      <div><strong>Timing:</strong> 11:00 AM to 1:00PM and 2:00PM to 4:00PM</div>
                      <div><strong>Name of the Speaker:</strong> Mrs. Anita Shingade,Mrs. Anuja Jadhav and Mrs. Mukta Jamage</div>
                    </div>
                    <p class="small fst-italic text-muted mb-0">Here are some of the Glimpses:</p>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                      <?php for ($i = 1; $i <= 4; $i++): $src = "assets/images/2023/workshops/workshop-deep-learning-0{$i}.jpg"; ?>
                      <div class="col">
                        <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="<?= pccoe_e($src) ?>" data-lightbox-caption="Deep Learning Workshop" tabindex="0" role="button" aria-label="View Deep Learning Workshop photo <?= $i ?>">
                          <div class="aiml-gallery-thumb">
                            <img src="<?= pccoe_e($src) ?>" alt="Deep Learning Workshop" loading="lazy" decoding="async">
                            <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                          </div>
                        </figure>
                      </div>
                      <?php endfor; ?>
                    </div>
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
