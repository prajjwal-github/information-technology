<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Student Development and Welfare | PCCOE Information Technology';
$pageDescription = 'Student Development and Welfare - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Student Development and Welfare, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Student Development and Welfare';
$breadcrumbs = ['Student Corner', 'Student Development and Welfare'];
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
              <i class="fa-solid fa-hands-holding-child" aria-hidden="true"></i> SDW
            </h2>
          </div>
          <div class="content-card-body">
            <div class="accordion pccoe-accordion" id="sdwTopAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwTopHeading1">
                  <button aria-controls="sdwTopCollapse1" aria-expanded="true" class="accordion-button" data-bs-target="#sdwTopCollapse1" data-bs-toggle="collapse" type="button">
                    SDW Team
                  </button>
                </h3>
                <div aria-labelledby="sdwTopHeading1" class="accordion-collapse collapse show" data-bs-parent="#sdwTopAccordion" id="sdwTopCollapse1">
                  <div class="accordion-body">
                    <div class="row justify-content-center mb-4">
                      <div class="col-sm-6 col-md-4">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="Mrs. Tanuja Patankar" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/faculty-tanuja-patankar.webp">
                          </div>
                          <h4 class="faculty-card-name">Mrs. Tanuja Patankar</h4>
                          <p class="faculty-card-desig mb-0">SDW Co-ordinator</p>
                        </article>
                      </div>
                    </div>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 justify-content-center">
                      <div class="col">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="Mrs. Shradha Tawade" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/faculty-shradha-tawade.webp">
                          </div>
                          <h4 class="faculty-card-name">Mrs. Shradha Tawade</h4>
                          <p class="faculty-card-desig mb-0">ITSA Coordinator</p>
                        </article>
                      </div>
                      <div class="col">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="Mrs. Radha Deoghare" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-radha-deoghare.webp">
                          </div>
                          <h4 class="faculty-card-name">Mrs. Radha Deoghare</h4>
                          <p class="faculty-card-desig mb-0">Higher Study Cell</p>
                        </article>
                      </div>
                      <div class="col">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="Mrs. Shweta Devdas" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-shweta-devdas.jpg">
                          </div>
                          <h4 class="faculty-card-name">Mrs. Shweta Devdas</h4>
                          <p class="faculty-card-desig mb-0">Art Circle Cell</p>
                        </article>
                      </div>
                      <div class="col">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="Mr. Rohit Tate" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-rohit-tate.jpg">
                          </div>
                          <h4 class="faculty-card-name">Mr. Rohit Tate</h4>
                          <p class="faculty-card-desig mb-0">NSS/ISR/</p>
                        </article>
                      </div>
                      <div class="col">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="Mr. Deepak Wankhedekar" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/staff-deepak-wankhedekar.jpg">
                          </div>
                          <h4 class="faculty-card-name">Mr. Deepak Wankhedekar</h4>
                          <p class="faculty-card-desig mb-0">Sports</p>
                        </article>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwTopHeading2">
                  <button aria-controls="sdwTopCollapse2" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#sdwTopCollapse2" data-bs-toggle="collapse" type="button">
                    SDW Goal's &amp; Objectives
                  </button>
                </h3>
                <div aria-labelledby="sdwTopHeading2" class="accordion-collapse collapse" data-bs-parent="#sdwTopAccordion" id="sdwTopCollapse2">
                  <div class="accordion-body">
                    <p class="fw-bold text-navy-dark mb-2">Goals</p>
                    <ul class="text-secondary lh-relaxed mb-3">
                      <li>To ensure the holistic overall development of students through various Co-curricular and extra curricular activities</li>
                      <li>To imbibe social awareness and responsibilities sense among the students that enrich the community.</li>
                    </ul>
                    <p class="fw-bold text-navy-dark mb-2">Objectives</p>
                    <ul class="text-secondary lh-relaxed mb-0">
                      <li>To create a competitive environment for students.</li>
                      <li>To boost confidence and improve technical competence among the students through various technical &amp; non-technical event.</li>
                      <li>To build team work spirit by involving more number of students in organisation and management of events/symposium.</li>
                      <li>To develop leadership and initiative, and to inculcate a sense of responsibility.</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-sitemap" aria-hidden="true"></i> Student Association and Cells
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 text-center">
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block text-decoration-none text-navy-dark" href="itsa-event.php">
                    <div class="ratio ratio-16x9 bg-white mb-2">
                      <img alt="ITSA Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/itsa-logo.png">
                    </div>
                    <span class="small fw-semibold d-block">ITSA</span>
                  </a>
                  <div class="card-footer bg-white border-top py-2 mt-auto">
                    <a class="btn btn-primary btn-sm fw-semibold" href="itsa-event.php">Click Here</a>
                  </div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block text-decoration-none text-navy-dark" href="itsa-event.php">
                    <div class="ratio ratio-16x9 bg-white mb-2">
                      <img alt="NSS Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/nss-logo.png">
                    </div>
                    <span class="small fw-semibold d-block">NSS / ISR CELL</span>
                  </a>
                  <div class="card-footer bg-white border-top py-2 mt-auto">
                    <a class="btn btn-primary btn-sm fw-semibold" href="itsa-event.php">Click Here</a>
                  </div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block text-decoration-none text-navy-dark" href="itsa-event.php">
                    <div class="ratio ratio-16x9 bg-white mb-2">
                      <img alt="Art Circle Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/art-circle-logo.jpg">
                    </div>
                    <span class="small fw-semibold d-block">Art Circle Cell</span>
                  </a>
                  <div class="card-footer bg-white border-top py-2 mt-auto">
                    <a class="btn btn-primary btn-sm fw-semibold" href="itsa-event.php">Click Here</a>
                  </div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block text-decoration-none text-navy-dark" href="higher-study-cell-events.php">
                    <div class="ratio ratio-16x9 bg-white mb-2">
                      <img alt="Higher Study Cell Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/higher-study-cell-logo.jpg">
                    </div>
                    <span class="small fw-semibold d-block">Higher Study Cell</span>
                  </a>
                  <div class="card-footer bg-white border-top py-2 mt-auto">
                    <a class="btn btn-primary btn-sm fw-semibold" href="higher-study-cell-events.php">Click Here</a>
                  </div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <a class="p-3 bg-light d-block text-decoration-none text-navy-dark" href="itsa-event.php">
                    <div class="ratio ratio-16x9 bg-white mb-2">
                      <img alt="Sports Cell Logo" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/common/student-dev-welfare/sports-logo.jpg">
                    </div>
                    <span class="small fw-semibold d-block">Sports Cell</span>
                  </a>
                  <div class="card-footer bg-white border-top py-2 mt-auto">
                    <a class="btn btn-primary btn-sm fw-semibold" href="itsa-event.php">Click Here</a>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chart-simple" aria-hidden="true"></i> Student Satisfaction Index (%)
            </h2>
          </div>
          <div class="content-card-body">
            <div class="accordion pccoe-accordion" id="sdwSsiAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwSsiHeading1">
                  <button aria-controls="sdwSsiCollapse1" aria-expanded="true" class="accordion-button" data-bs-target="#sdwSsiCollapse1" data-bs-toggle="collapse" type="button">
                    "Student Satisfaction Index (%)"
                  </button>
                </h3>
                <div aria-labelledby="sdwSsiHeading1" class="accordion-collapse collapse show" data-bs-parent="#sdwSsiAccordion" id="sdwSsiCollapse1">
                  <div class="accordion-body">
                    <div class="table-responsive pccoe-table-wrap">
                      <table class="table table-bordered align-middle pccoe-table mb-0">
                        <thead>
                          <tr>
                            <th scope="col" rowspan="2">Parameter</th>
                            <th scope="col">AY 2023-24</th>
                            <th scope="col" colspan="2" class="text-center">AY 2022-23</th>
                            <th scope="col" colspan="2" class="text-center">AY 2021-22</th>
                          </tr>
                          <tr>
                            <th scope="col">Sem - I</th>
                            <th scope="col">Sem - I</th>
                            <th scope="col">Sem - II</th>
                            <th scope="col">Sem - I</th>
                            <th scope="col">Sem II</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr><td>Academics</td><td>88.33</td><td>33.64</td><td>38.12</td><td>85.79</td><td>83.21</td></tr>
                          <tr><td>Skill Development, Individual Growth and Overall Personality</td><td>84.5</td><td>74.15</td><td>76.97</td><td>84.12</td><td>82.18</td></tr>
                          <tr><td>Infrastructural Facilities</td><td>87.7</td><td>78.8</td><td>80.98</td><td>84.02</td><td>84.2</td></tr>
                          <tr><td>Scope and Facilities for Innovation, Research and Development</td><td>85.67</td><td>78.69</td><td>79.04</td><td>86.87</td><td>86.17</td></tr>
                          <tr><td>Placement and Higher Studies</td><td>79.11</td><td>79.62</td><td>78.59</td><td>88.54</td><td>84.23</td></tr>
                          <tr class="fw-bold bg-navy-wash"><td>Overall</td><td>81.33</td><td>79.2</td><td>80.16</td><td>85.21</td><td>85.26</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-trophy" aria-hidden="true"></i> Activities
            </h2>
          </div>
          <div class="content-card-body">
            <div class="accordion pccoe-accordion" id="sdwActivitiesAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwActHeading1">
                  <button aria-controls="sdwActCollapse1" aria-expanded="true" class="accordion-button" data-bs-target="#sdwActCollapse1" data-bs-toggle="collapse" type="button">
                    "The Best Outgoing Student - IT PCCOE"
                  </button>
                </h3>
                <div aria-labelledby="sdwActHeading1" class="accordion-collapse collapse show" data-bs-parent="#sdwActivitiesAccordion" id="sdwActCollapse1">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <ul class="text-secondary lh-relaxed mb-0">
                      <li>PCCoE Best Outgoing Of the Year 2023-24 from IT Final Year B.Tech Student Suraj Jha</li>
                      <li>He is institute level winner for Ripu Daman Singh Award Trophy cash prize of Rs. 21,000.</li>
                    </ul>
                    <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2023-24/student-dev-welfare/best-outgoing-student-suraj-jha.webp" data-lightbox-caption="The Best Outgoing Student - IT PCCOE Suraj Jha" tabindex="0" role="button" aria-label="View The Best Outgoing Student - IT PCCOE Suraj Jha">
                      <div class="p-3 bg-white text-center">
                        <img alt="The Best Outgoing Student - IT PCCOE Suraj Jha" class="img-fluid rounded mx-auto" loading="lazy" decoding="async" src="assets/images/2023-24/student-dev-welfare/best-outgoing-student-suraj-jha.webp">
                      </div>
                    </figure>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwActHeading2">
                  <button aria-controls="sdwActCollapse2" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#sdwActCollapse2" data-bs-toggle="collapse" type="button">
                    Workshop on "Research Opportunities in Computer Science" at IIT Bombay
                  </button>
                </h3>
                <div aria-labelledby="sdwActHeading2" class="accordion-collapse collapse" data-bs-parent="#sdwActivitiesAccordion" id="sdwActCollapse2">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <ul class="text-secondary lh-relaxed mb-0">
                      <li>45 students from the IT Department attended the ACM Workshop on "Research Opportunities in Computer Science" at IIT Bombay on 24th February, 2024.</li>
                      <li>Event was organized at CSE department IIT Bombay, IIT Bombay Professors, IIT Hyderabad Professors have guided our students on research schemes at IITs and projects going on in CSE department.</li>
                    </ul>
                    <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2024/student-dev-welfare/acm-it-collage.webp" data-lightbox-caption="ACM Workshop on Research Opportunities in Computer Science at IIT Bombay" tabindex="0" role="button" aria-label="View ACM Workshop collage">
                      <div class="p-3 bg-white text-center">
                        <img alt="ACM Workshop on Research Opportunities in Computer Science at IIT Bombay" class="img-fluid rounded mx-auto" loading="lazy" decoding="async" src="assets/images/2024/student-dev-welfare/acm-it-collage.webp">
                      </div>
                    </figure>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwActHeading3">
                  <button aria-controls="sdwActCollapse3" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#sdwActCollapse3" data-bs-toggle="collapse" type="button">
                    PROJECT - RISE : PCCOE IEEE branch and ITSA team has successfully completed Event 1: Educational Awareness
                  </button>
                </h3>
                <div aria-labelledby="sdwActHeading3" class="accordion-collapse collapse" data-bs-parent="#sdwActivitiesAccordion" id="sdwActCollapse3">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <ul class="text-secondary lh-relaxed mb-0">
                      <li>PCCOE IEEE branch and ITSA team has successfully completed <strong>Event 1: Educational Awareness</strong></li>
                      <li>At Jadhav Vasti, Ravet under the guidance of Dr. Sonali Patil mam and Anuja Jadhav mam 👏👏👏.</li>
                      <li>For this Project RISE student branch has received Rs. 20,000/- from HTA IEEE region 10 and IEEE Pune Section.</li>
                    </ul>
                    <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/undated/student-dev-welfare/project-rise-collage.webp" data-lightbox-caption="PROJECT - RISE: PCCOE IEEE branch and ITSA team" tabindex="0" role="button" aria-label="View PROJECT - RISE collage">
                      <div class="p-3 bg-white text-center">
                        <img alt="PROJECT - RISE: PCCOE IEEE branch and ITSA team" class="img-fluid rounded mx-auto" loading="lazy" decoding="async" src="assets/images/undated/student-dev-welfare/project-rise-collage.webp">
                      </div>
                    </figure>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="sdwActHeading4">
                  <button aria-controls="sdwActCollapse4" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#sdwActCollapse4" data-bs-toggle="collapse" type="button">
                    A Three day State level event " PRAXIS "
                  </button>
                </h3>
                <div aria-labelledby="sdwActHeading4" class="accordion-collapse collapse" data-bs-parent="#sdwActivitiesAccordion" id="sdwActCollapse4">
                  <div class="accordion-body d-flex flex-column gap-3">
                    <ul class="text-secondary lh-relaxed mb-0">
                      <li>A Three day State level event " PRAXIS " was conducted from 21st Feb to 23rd Feb, 2024</li>
                      <li>Total 1200 registrations and 2000+ participants were present on these three days at our campus from various states and districts. Total 9 technical and non-technical events were conducted.</li>
                    </ul>
                    <div class="row row-cols-1 row-cols-md-3 g-3">
                      <div class="col">
                        <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/2024/student-dev-welfare/praxis-blue-bit-hackathon.webp" data-lightbox-caption="State level event PRAXIS" tabindex="0" role="button" aria-label="View PRAXIS Blue Bit Hackathon">
                          <div class="ratio ratio-4x3">
                            <img alt="State level event PRAXIS" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" src="assets/images/2024/student-dev-welfare/praxis-blue-bit-hackathon.webp">
                            <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                          </div>
                        </figure>
                      </div>
                      <div class="col">
                        <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/2024/student-dev-welfare/praxis-01.webp" data-lightbox-caption="State level event PRAXIS" tabindex="0" role="button" aria-label="View PRAXIS photo">
                          <div class="ratio ratio-4x3">
                            <img alt="State level event PRAXIS" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" src="assets/images/2024/student-dev-welfare/praxis-01.webp">
                            <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                          </div>
                        </figure>
                      </div>
                      <div class="col">
                        <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/2024/student-dev-welfare/praxis-ipl-auction-02.webp" data-lightbox-caption="State level event PRAXIS" tabindex="0" role="button" aria-label="View PRAXIS IPL Auction">
                          <div class="ratio ratio-4x3">
                            <img alt="State level event PRAXIS" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" src="assets/images/2024/student-dev-welfare/praxis-ipl-auction-02.webp">
                            <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                          </div>
                        </figure>
                      </div>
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
