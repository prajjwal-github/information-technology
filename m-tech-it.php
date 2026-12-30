<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'M.Tech(AI & DS) IT Engineering | PCCOE Information Technology';
$pageDescription = 'M.Tech(AI &amp; DS) IT Engineering - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'M.Tech(AI & DS) IT Engineering, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'M.Tech(AI & DS) IT Engineering';
$breadcrumbs = ['Academics', 'M.Tech(AI & DS) IT Engineering'];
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
              <i class="fa-solid fa-user-graduate" aria-hidden="true"></i> M.Tech.(AI &amp; DS) Academic Coordinator Team
            </h2>
          </div>
          <div class="content-card-body">
            <!-- #18 Coordinator Split Desk -->
            <div class="hod-profile-layout mb-0">
              <article class="coordinator-profile-card hod-portrait-card text-center">
                <div class="profile-photo-wrap">
                  <a href="https://sites.google.com/view/mrsrohinipise" rel="noopener noreferrer" target="_blank">
                    <img alt="M.Tech(AI &amp; DS) IT Engineering" class="profile-photo" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-rohini-pise.jpg">
                  </a>
                </div>
                <h3 class="faculty-card-name">Dr. Rohini Pise</h3>
                <div class="faculty-card-desig">PG Coordinator (Associate Professor)</div>
                <div class="coordinator-contact-box">
                  <div class="coordinator-contact-row">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <div><a href="mailto:rohini.pise@pccoepune.org" class="text-break">rohini.pise@pccoepune.org</a></div>
                  </div>
                </div>
              </article>
              <div class="profile-message">
                <p class="lh-loose text-secondary mb-3">
                  <strong>M.Tech. in Artificial Intelligence &amp; Data Science</strong> is an Autonomous Postgraduate course in the discipline of Information Technology affiliated to Savitribai Phule Pune University, Pune. ME - IT course has started in AY 2014-15. Under autonomy in AY 2022-23, ME Information Technology course is replaced by M.Tech.(AI &amp; DS) with new curriculum.
                </p>
                <p class="lh-loose text-secondary mb-0">
                  The curriculum is designed in a such way that it adds the technical value additions to the technical capabilities of the students and it also inculcates the research aptitude among the students.
                </p>
              </div>
            </div>
          </div>
        </section>

        <!-- #09 Bootstrap 5 Accordion List (First Item Active Only) -->
        <div class="accordion pccoe-accordion" id="mtechAccordion">

          <!-- 1. About M.Tech (Default Open) -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="aboutPage">
              <button aria-controls="collapseOne" aria-expanded="true" class="accordion-button" data-bs-target="#collapseOne" data-bs-toggle="collapse" type="button">
                About M.Tech. in Artificial Intelligence &amp; Data Science
              </button>
            </h2>
            <div aria-labelledby="aboutPage" class="accordion-collapse collapse show" data-bs-parent="#mtechAccordion" id="collapseOne">
              <div class="accordion-body">
                <p class="text-secondary lh-relaxed mb-3">
                  Department of Information Technology offers Postgraduate course M.Tech. in Artificial Intelligence &amp; Data Science affiliated to SPPU Pune. PCCOE being an Autonomous Institute affiliated to SPPU, the syllabus is meticulously designed by the expert faculty and approved by the Board of Studies. The Program aims to equip the students with the required skill set in Artificial Intelligence &amp; Data Science and make them job ready.<br>
                  It supports the Research, Entrepreneurship, Startups and Employability. Clustering of elective subjects leads to specialization.<br>
                  In addition to the curriculum, Academic and Research environment of PCCOE flourish the overall personality of the students to succeed in their future endeavors.
                </p>

                <h3 class="h6 fw-bold text-navy-dark mb-2">Year of Establishment</h3>
                <div class="table-responsive pccoe-table-wrap mb-3">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col">PG (Year)</th>
                        <th scope="col" class="text-center">Intake</th>
                        <th scope="col" class="text-center">Students Enrolled 2022-23</th>
                        <th scope="col" class="text-center">Students Enrolled 2023-24</th>
                        <th scope="col" class="text-center">Students Enrolled 2024-25</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>M. Tech. IT (2014)</td>
                        <td class="text-center">24</td>
                        <td class="text-center">-</td>
                        <td class="text-center">-</td>
                        <td class="text-center">-</td>
                      </tr>
                      <tr>
                        <td>M.Tech. AI-DS (2022)</td>
                        <td class="text-center">18</td>
                        <td class="text-center">05</td>
                        <td class="text-center">18</td>
                        <td class="text-center">18+ (2 EWS)</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <p class="fw-bold text-navy-dark mb-0">
                  DTE CODE: 6175<br>
                  Affiliated to: Savitribai Phule Pune University, Pune.
                </p>
              </div>
            </div>
          </div>

          <!-- 2. Syllabus -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="syllabusPage">
              <button aria-controls="collapseTwo" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseTwo" data-bs-toggle="collapse" type="button">
                Syllabus
              </button>
            </h2>
            <div aria-labelledby="syllabusPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapseTwo">
              <div class="accordion-body">
                <div class="row row-cols-1 row-cols-md-2 g-3">
                  <div class="col">
                    <a class="pdf-card h-100" href="assets/pdf/mtech-ai-ds-syllabus-wef-2026-27-regulation-2026.pdf" target="_blank" rel="noopener noreferrer">
                      <div class="pdf-card-left">
                        <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                        <div class="pdf-info">
                          <span class="pdf-title">Syllabus 26-28: Mtech AI &amp; DS syllabus WEF 2026-27 Regulation 2026</span>
                        </div>
                      </div>
                      <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="pdf-card h-100" href="assets/pdf/mtech-ai-ds-syllabus-wef-2024-25-version-3-240724-182912.pdf" target="_blank" rel="noopener noreferrer">
                      <div class="pdf-card-left">
                        <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                        <div class="pdf-info">
                          <span class="pdf-title">Syllabus 24-26: Mtech AI &amp; DS syllabus WEF 2024-25 Version 3</span>
                        </div>
                      </div>
                      <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="pdf-card h-100" href="assets/pdf/mtech-ai-ds-syllabus-wef-2023-24-version-2-240724-182958.pdf" target="_blank" rel="noopener noreferrer">
                      <div class="pdf-card-left">
                        <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                        <div class="pdf-info">
                          <span class="pdf-title">Syllabus 23-25: MTech AI &amp; DS syllabus WEF 2023-24 Version 2</span>
                        </div>
                      </div>
                      <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </a>
                  </div>
                  <div class="col">
                    <a class="pdf-card h-100" href="assets/pdf/mtech-ai-ds-syllabus-wef-2022-23-version-1-240724-183030.pdf" target="_blank" rel="noopener noreferrer">
                      <div class="pdf-card-left">
                        <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                        <div class="pdf-info">
                          <span class="pdf-title">Syllabus 22-24: MTech-AI-DS syllabus WEF 2022-23 Version 1</span>
                        </div>
                      </div>
                      <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 3. Faculty and Staff -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="facultyPage">
              <button aria-controls="collapseFaculty" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseFaculty" data-bs-toggle="collapse" type="button">
                Faculty and Staff
              </button>
            </h2>
            <div aria-labelledby="facultyPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapseFaculty">
              <div class="accordion-body">
                <h3 class="h6 fw-bold text-navy-dark text-uppercase mb-3">LIST OF FACULTY MEMBERS</h3>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-4">
                  <div class="col">
                    <article class="faculty-card h-100">
                      <div class="faculty-avatar-box">
                        <img alt="M.Tech(AI &amp; DS) IT Engineering" class="faculty-avatar-img" loading="lazy" decoding="async" src="assets/images/common/m-tech-it/faculty-jayashree-katti.jpg">
                      </div>
                      <h4 class="faculty-card-name">Dr.Jayshree Katti</h4>
                      <div class="faculty-card-desig">Professor &amp; Head</div>
                      <div class="faculty-card-qual">Ph.D (Comp),M.E.(CSE), BE (CSE)</div>
                      <span class="faculty-card-exp"><i class="fa-solid fa-briefcase" aria-hidden="true"></i> 20 Years</span>
                      <div class="small text-secondary mb-3">Cryptography,Parallel Computing, Augmented and Virtual Reality</div>
                      <div class="faculty-actions">
                        <a href="mailto:jayashree.katti@pccoepune.org" class="text-navy fw-semibold small text-break"><i class="fa-solid fa-envelope me-1" aria-hidden="true"></i>jayashree.katti@pccoepune.org</a>
                      </div>
                    </article>
                  </div>
                  <div class="col">
                    <article class="faculty-card h-100">
                      <div class="faculty-avatar-box">
                        <img alt="M.Tech(AI &amp; DS) IT Engineering" class="faculty-avatar-img" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-roshani-raut.jpg">
                      </div>
                      <h4 class="faculty-card-name">Dr.Roshani Raut</h4>
                      <div class="faculty-card-desig">Professor, Dean International Relations</div>
                      <div class="faculty-card-qual">Ph.D (Comp),M.E.(CSE), BE (CSE)</div>
                      <div class="small text-secondary mb-3">Data Mining, Machine Learning, Deep Learning</div>
                      <div class="faculty-actions">
                        <a href="mailto:roshani.raut@pccoepune.org" class="text-navy fw-semibold small text-break"><i class="fa-solid fa-envelope me-1" aria-hidden="true"></i>roshani.raut@pccoepune.org</a>
                      </div>
                    </article>
                  </div>
                  <div class="col">
                    <article class="faculty-card h-100">
                      <div class="faculty-avatar-box">
                        <img alt="M.Tech(AI &amp; DS) IT Engineering" class="faculty-avatar-img" loading="lazy" decoding="async" src="assets/images/common/faculty-profile/faculty-rajesh-phursule.jpg">
                      </div>
                      <h4 class="faculty-card-name">Dr. Rajesh N. Phursule</h4>
                      <div class="faculty-card-desig">Associate Professor</div>
                      <div class="faculty-card-qual">Ph.D.(Comp) M.Tech.(Comp) B.Tech.(Comp)</div>
                      <div class="small text-secondary mb-3">IOT, 3D Printing, Cyber Security, Machine Learning</div>
                      <div class="faculty-actions">
                        <a href="mailto:rajesh.phursule@pccoepune.org" class="text-navy fw-semibold small text-break"><i class="fa-solid fa-envelope me-1" aria-hidden="true"></i>rajesh.phursule@pccoepune.org</a>
                      </div>
                    </article>
                  </div>
                </div>

                <h3 class="h6 fw-bold text-navy-dark text-uppercase mb-3">LIST OF STAFF MEMBERS</h3>
                <div class="table-responsive pccoe-table-wrap">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col" class="text-center">Sr.no</th>
                        <th scope="col">Name</th>
                        <th scope="col">Designation</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th scope="row" class="text-center">1</th>
                        <td>Mr. Nitin Gaikwad (Diploma in Computer)</td>
                        <td>Lab Assistant</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-center">2</th>
                        <td>Mr. Nitin Kurhade</td>
                        <td>Lab Attendant</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- 4. Academics -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="academicsPage">
              <button aria-controls="collapseAcademics" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseAcademics" data-bs-toggle="collapse" type="button">
                Academics
              </button>
            </h2>
            <div aria-labelledby="academicsPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapseAcademics">
              <div class="accordion-body">
                <p class="text-secondary lh-relaxed mb-3">
                  <strong>M.Tech. in Artificial Intelligence &amp; Data Science</strong> program is highly structured to cater the need of the industry to take on the technical challenges posed in twenty first century. The courses are modular in approach with classroom lectures, assignments and individual projects, aimed at creating leaders capable of handling the industry design projects. The objective is to consolidate the basic and advanced knowledge of Artifical Intelligence &amp; Data Science necessary for the development of the Engineer.
                </p>

                <h3 class="h6 fw-bold text-navy-dark mb-2">Best Practices</h3>
                <div class="bg-light p-3 rounded-3 border mb-4">
                  <ul class="spec-list mb-0">
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Effective course delivery</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Blending of Online Teaching and Classroom Delivery</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Technical interdisciplinary knowledge through open electives.</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Clustering of elective subjects leads to specialization.</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Career opportunities through Industry Institute Interaction</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Care and concern for students through regular counseling</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Research guidance by promoting various R&amp;D activities</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Systematic and timely completion of research projects</span></li>
                    <li class="spec-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Dedicated year for the Project and Internship</span></li>
                  </ul>
                </div>

                <h3 class="h6 fw-bold text-navy-dark mb-2">University Rank Holders: 2016-17</h3>
                <div class="table-responsive pccoe-table-wrap mb-4">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col" class="text-center">Sr.No</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Sem II SGPA</th>
                        <th scope="col">Class</th>
                        <th scope="col">University Merit No. (Branch Wise)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr><th scope="row" class="text-center">1</th><td>Koli Arti Srimant</td><td>9.59</td><td>Distinction</td><td><span class="pccoe-pill pccoe-pill-top">Rank 1</span></td></tr>
                      <tr><th scope="row" class="text-center">2</th><td>Divya Pritam</td><td>9.37</td><td>Distinction</td><td><span class="pccoe-pill">Rank 2</span></td></tr>
                      <tr><th scope="row" class="text-center">3</th><td>Katkade Sarika Prakash</td><td>9.14</td><td>Distinction</td><td><span class="pccoe-pill">Rank 5</span></td></tr>
                      <tr><th scope="row" class="text-center">4</th><td>Jain Anuraj Pradipkumar</td><td>9.12</td><td>Distinction</td><td><span class="pccoe-pill">Rank 5</span></td></tr>
                      <tr><th scope="row" class="text-center">5</th><td>Chaudhari Harshali Shrikant</td><td>9.05</td><td>Distinction</td><td><span class="pccoe-pill">Rank 6</span></td></tr>
                      <tr><th scope="row" class="text-center">6</th><td>Ghule Sanket Dnyaneshwar</td><td>9.03</td><td>Distinction</td><td><span class="pccoe-pill">Rank 8</span></td></tr>
                    </tbody>
                  </table>
                </div>

                <h3 class="h6 fw-bold text-navy-dark mb-2">University Rank Holders: 2015-16</h3>
                <div class="table-responsive pccoe-table-wrap">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col" class="text-center">Sr.No</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Sem II SGPA</th>
                        <th scope="col">Class</th>
                        <th scope="col">University Merit No. (Branch Wise)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr><th scope="row" class="text-center">1</th><td>Badre Shalakha Rameshrao</td><td>9.5</td><td>Distinction</td><td><span class="pccoe-pill pccoe-pill-top">Rank 1</span></td></tr>
                      <tr><th scope="row" class="text-center">2</th><td>Madane Manish Sanjay</td><td>9.25</td><td>Distinction</td><td><span class="pccoe-pill">Rank 2</span></td></tr>
                      <tr><th scope="row" class="text-center">3</th><td>Bodke Meenal Ramakant</td><td>9.21</td><td>Distinction</td><td><span class="pccoe-pill">Rank 4</span></td></tr>
                      <tr><th scope="row" class="text-center">4</th><td>Jain Anuraj Pradipkumar</td><td>9.12</td><td>Distinction</td><td><span class="pccoe-pill">Rank 5</span></td></tr>
                      <tr><th scope="row" class="text-center">5</th><td>Funde Archana Ganesh</td><td>9.04</td><td>Distinction</td><td><span class="pccoe-pill">Rank 6</span></td></tr>
                      <tr><th scope="row" class="text-center">6</th><td>Kasat Neha Rajendra</td><td>8.95</td><td>Distinction</td><td><span class="pccoe-pill">Rank 9</span></td></tr>
                      <tr><th scope="row" class="text-center">7</th><td>Deshmukh Shraddha Gajanan</td><td>8.92</td><td>Distinction</td><td><span class="pccoe-pill">Rank 10</span></td></tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- 5. Activities -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="activitiesPage">
              <button aria-controls="collapseActivities" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseActivities" data-bs-toggle="collapse" type="button">
                Activities
              </button>
            </h2>
            <div aria-labelledby="activitiesPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapseActivities">
              <div class="accordion-body">
                <ul class="spec-list mb-3">
                  <li class="spec-item">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span>Guest Session Organized on "DATA SCIENCE CAREERS: CURRENT OPPORTUNITIES" hosted by our esteemed speaker Surabhi Metre, Data scientist Associate at JP Morgan chase &amp; Co., India.</span>
                  </li>
                </ul>
                <div class="row row-cols-1 row-cols-md-3 g-3">
                  <?php for ($i = 1; $i <= 3; $i++): $n = sprintf('%02d', $i); ?>
                    <div class="col">
                      <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/m-tech-it/data-science-careers-guest-session-<?= $n ?>.jpg" data-lightbox-caption="Data Science Careers: Current Opportunities">
                        <div class="aiml-gallery-thumb">
                          <img alt="M.Tech(AI &amp; DS) IT Engineering" loading="lazy" decoding="async" src="assets/images/undated/m-tech-it/data-science-careers-guest-session-<?= $n ?>.jpg">
                          <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                        </div>
                      </figure>
                    </div>
                  <?php endfor; ?>
                </div>
              </div>
            </div>
          </div>

          <!-- 6. Placements -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="PlacementPage">
              <button aria-controls="collapsePlacement" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapsePlacement" data-bs-toggle="collapse" type="button">
                Placements
              </button>
            </h2>
            <div aria-labelledby="PlacementPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapsePlacement">
              <div class="accordion-body">
                <h3 class="h6 fw-bold text-navy-dark text-uppercase mb-3">Major Recruiters</h3>
                <!-- #21 Recruiter Logo Wall -->
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-6 g-3 mb-4">
                  <?php
                  $mtechRecruiters = [
                      ['Accenture', 'assets/images/common/m-tech-it/accenture.png'],
                      ['Bitwise', 'assets/images/common/m-tech-it/bitwise.png'],
                      ['L&T_Infotech', 'assets/images/common/m-tech-it/l-t-infotech.jpg'],
                      ['Capgemini', 'assets/images/common/m-tech-it/capgemini.png'],
                      ['Schindler', 'assets/images/common/m-tech-it/schindler.jpg'],
                      ['Persistent_Systems', 'assets/images/common/m-tech-it/persistent-systems.jpg'],
                  ];
                  foreach ($mtechRecruiters as [$rName, $rImg]): ?>
                    <div class="col">
                      <div class="pccoe-recruiter-logo-card" title="<?= pccoe_e($rName) ?>">
                        <div class="ratio ratio-16x9 bg-white">
                          <img src="<?= pccoe_e($rImg) ?>" alt="<?= pccoe_e($rName) ?>" class="w-100 h-100 object-fit-contain p-1" loading="lazy" decoding="async">
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <h3 class="h6 fw-bold text-navy-dark mb-2">Companies Providing Internship Opportunities</h3>
                <ul class="small text-secondary mb-4">
                  <li>IBM</li>
                  <li>Knorr Bremse</li>
                  <li>Airports Authority of India</li>
                  <li>BMC</li>
                  <li>Schindler</li>
                  <li>Bitwise</li>
                  <li>3DPLM</li>
                  <li>CDAC, Pune</li>
                  <li>Gensol Electric Vehicle Pvt. Ltd.</li>
                  <li>Pubmatic</li>
                  <li>Syngenta</li>
                </ul>

                <h3 class="h6 fw-bold text-navy-dark mb-2">Placement Data</h3>
                <div class="table-responsive pccoe-table-wrap">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col" class="text-center">Sr.No</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Company</th>
                        <th scope="col">Salary (LPA)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr><th scope="row" class="text-center">1</th><td>Amol Angre</td><td>Worley Services India Pvt. Ltd.</td><td></td></tr>
                      <tr><th scope="row" class="text-center">2</th><td>Palash Manish Potnurwar</td><td>FIS Global</td><td>9.4</td></tr>
                      <tr><th scope="row" class="text-center">3</th><td>Ankush Prakashrao Malode</td><td>Cognizant</td><td>4</td></tr>
                      <tr><th scope="row" class="text-center">4</th><td>Salve Shubham Sharad</td><td>Capgemini</td><td>4</td></tr>
                      <tr><th scope="row" class="text-center">5</th><td>Ankita Rajendra Joshi</td><td>HCL</td><td>6</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- 7. Achievements -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="achievementsPage">
              <button aria-controls="collapseAchievements" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseAchievements" data-bs-toggle="collapse" type="button">
                Achievements
              </button>
            </h2>
            <div aria-labelledby="achievementsPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapseAchievements">
              <div class="accordion-body">
                <p class="fst-italic fw-semibold text-navy-dark mb-3">Our students received Best paper award in iPGCon 2019 and 2021.</p>
                <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
                  <div class="col">
                    <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/m-tech-it/ipgcon-best-paper-award-01.png" data-lightbox-caption="Best paper award in iPGCon 2019 and 2021">
                      <div class="aiml-gallery-thumb">
                        <img alt="Best paper award in iPGCon 2019 and 2021" loading="lazy" decoding="async" src="assets/images/undated/m-tech-it/ipgcon-best-paper-award-01.png">
                        <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                      </div>
                    </figure>
                  </div>
                  <div class="col">
                    <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/undated/m-tech-it/ipgcon-best-paper-award-02.png" data-lightbox-caption="Best paper award in iPGCon 2019 and 2021">
                      <div class="aiml-gallery-thumb">
                        <img alt="Best paper award in iPGCon 2019 and 2021" loading="lazy" decoding="async" src="assets/images/undated/m-tech-it/ipgcon-best-paper-award-02.png">
                        <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                      </div>
                    </figure>
                  </div>
                </div>

                <h3 class="h6 fw-bold text-navy-dark mb-2">Research &amp; Publications</h3>
                <div class="table-responsive pccoe-table-wrap">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col">International Publications</th>
                        <th scope="col">2022-23</th>
                        <th scope="col">2023-24</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th scope="row">International Conferences</th>
                        <td>02</td>
                        <td>05</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- 8. Distinguished Alumni -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="alumniPage">
              <button aria-controls="collapseAlumni" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseAlumni" data-bs-toggle="collapse" type="button">
                Distinguished Alumni
              </button>
            </h2>
            <div aria-labelledby="alumniPage" class="accordion-collapse collapse" data-bs-parent="#mtechAccordion" id="collapseAlumni">
              <div class="accordion-body">
                <div class="table-responsive pccoe-table-wrap mb-4">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <thead>
                      <tr>
                        <th scope="col" class="text-center">Sr.No</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Industry</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr><th scope="row" class="text-center">1</th><td>Amol Angre</td><td>Worley Services India Pvt. Ltd.</td></tr>
                      <tr><th scope="row" class="text-center">2</th><td>Ms. Vrushali More</td><td>Infosys</td></tr>
                      <tr><th scope="row" class="text-center">3</th><td>Ms. Shruti Mohrir</td><td>Dassault Systemes</td></tr>
                      <tr><th scope="row" class="text-center">4</th><td>Mr. Rahul Badekar</td><td>Amdocs</td></tr>
                      <tr><th scope="row" class="text-center">5</th><td>Ms. Sachi Agrawal</td><td>TCS</td></tr>
                      <tr><th scope="row" class="text-center">6</th><td>Ms. Chitra Patil</td><td>Bitwise</td></tr>
                      <tr><th scope="row" class="text-center">7</th><td>Ms. Manjushree Hingmire</td><td>Schindler</td></tr>
                    </tbody>
                  </table>
                </div>

                <h3 class="h6 fw-bold text-navy-dark text-uppercase mb-2">Entrepreneur</h3>
                <div class="table-responsive pccoe-table-wrap">
                  <table class="table table-bordered align-middle pccoe-table mb-0">
                    <tbody>
                      <tr>
                        <th scope="row" class="text-center w-50px">1</th>
                        <td>Mr. Deerajkumar Roy</td>
                        <td>Transition Computing Pvt Ltd.,Pune</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Preserved Kalpataru Modal (#34) -->
        <div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="staticBackdrop" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
              <div class="modal-header bg-navy-gradient border-bottom border-2 border-warning">
                <h2 class="modal-title fs-5 text-white" id="staticBackdropLabel">Kalpataru</h2>
                <button aria-label="Close" class="btn-close btn-close-white" data-bs-dismiss="modal" type="button"></button>
              </div>
              <div class="modal-body">
                <a class="pccoe-pill-pdf" href="assets/pdf/kalpataru-poster.pdf" rel="noopener noreferrer" target="_blank">
                  <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> View document
                </a>
              </div>
            </div>
          </div>
        </div>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
