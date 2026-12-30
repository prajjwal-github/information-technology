<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Placements | PCCOE Information Technology';
$pageDescription = 'Placements - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Placements, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Placements';
$breadcrumbs = ['Placements', 'Placements'];
$sidebarSection = 'placements';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Placements Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-user-tie" aria-hidden="true"></i> Department III Coordinator
            </h2>
          </div>
          <div class="content-card-body">
            <!-- #18 Coordinator Split Profile Layout -->
            <div class="hod-profile-layout mb-0">
              <article class="coordinator-profile-card hod-portrait-card text-center">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" alt="Placements" loading="lazy" decoding="async" src="assets/images/common/placements/faculty-sphurti-deshmukh.png">
                </div>
                <h3 class="faculty-card-name">Ms.Shpurti Deshmukh</h3>
                <div class="faculty-card-desig">Department III Coordinator</div>
              </article>
              <div class="profile-message">
                <p class="lh-loose text-secondary mb-0">
                  <strong>Industry Institute Interaction(III)</strong> caters for enhancing not only the employability skills of the passing out students but also the overall development of students. The cell organizes on campus and off campus recruitments and pre-placement training programs through Aptitude tests, Group Discussions, Interviews and presentation skills in collaboration with the industries and alumni. Mock interviews and GDs are conducted on a regular basis so as to equip final and pre-final year students to face the challenges of the recruitment scenario. Large numbers of students are absorbed by the companies from the nearby industrial area. Almost all our eligible students get placed in various reputed companies every year.
                </p>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-building" aria-hidden="true"></i> INDUSTRIAL INSTITUTE INTERACTION
            </h2>
            <span class="content-card-badge">Major Recruiters</span>
          </div>
          <div class="content-card-body">
            <h3 class="h5 fw-bold text-navy-dark text-center mb-3">Major Recruiters</h3>
            <div class="row row-cols-2 row-cols-sm-4 g-3">
              <?php
              $recruiters = [
                ['assets/images/common/placements/capgemini.png', 'Capgemini'],
                ['assets/images/common/placements/directi.png', 'Directi'],
                ['assets/images/common/placements/veritas.jpg', 'Veritas'],
                ['assets/images/common/placements/ptc.png', 'PTC'],
                ['assets/images/common/placements/bmc-software.png', 'BMC Software'],
                ['assets/images/common/placements/amazon.png', 'Amazon'],
                ['assets/images/common/placements/accenture.png', 'Accenture'],
                ['assets/images/common/placements/yardi.png', 'Yardi'],
                ['assets/images/common/placements/tcs.png', 'TCS'],
                ['assets/images/common/placements/vmware.png', 'VMware'],
                ['assets/images/common/placements/schlumberger.png', 'Schlumberger'],
                ['assets/images/common/placements/morgan-stanley.png', 'Morgan Stanley'],
                ['assets/images/common/placements/ibm.png', 'IBM'],
                ['assets/images/common/placements/quantiphi.png', 'Quantiphi'],
              ];
              foreach ($recruiters as $rec): ?>
              <div class="col">
                <div class="pccoe-recruiter-logo-card" title="<?= pccoe_e($rec[1]) ?>">
                  <div class="ratio ratio-16x9 bg-white">
                    <img alt="<?= pccoe_e($rec[1]) ?>" class="w-100 h-100 object-fit-contain p-1" loading="lazy" decoding="async" src="<?= pccoe_e($rec[0]) ?>">
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-star" aria-hidden="true"></i> Placement Highlights
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-3 g-3">
              <div class="col">
                <div class="metric-card accent-cyan h-100">
                  <div class="metric-icon-box"><i class="fa-solid fa-trophy" aria-hidden="true"></i></div>
                  <div>
                    <div class="metric-label mb-1">Great Placements</div>
                    <p class="small text-secondary mb-0">Highest Package: 36 LPA<br>Average package: 7.5 LPA</p>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="metric-card accent-gold h-100">
                  <div class="metric-icon-box"><i class="fa-solid fa-building" aria-hidden="true"></i></div>
                  <div>
                    <div class="metric-label mb-1">Companies</div>
                    <div class="metric-number">45+</div>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="metric-card accent-sky h-100">
                  <div class="metric-icon-box"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></div>
                  <div>
                    <div class="metric-label mb-1">Offers for One Student</div>
                    <p class="small text-secondary mb-0">1 to 5 Comapnies</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-award" aria-hidden="true"></i> Highest Offer
            </h2>
          </div>
          <div class="content-card-body d-flex flex-column gap-3">
            <article class="card border shadow-sm overflow-hidden">
              <div class="row g-0 align-items-center">
                <div class="col-md-4">
                  <figure class="aiml-gallery-card border-0 shadow-none rounded-0 h-100 mb-0" data-lightbox-src="assets/images/undated/placements/suraj-jha-vedang-dadpe.jpg" data-lightbox-caption="Vedang Dadpe and Suraj Jha - Uber 53 LPA" tabindex="0" role="button" aria-label="View Vedang Dadpe and Suraj Jha offer">
                    <div class="ratio ratio-4x3">
                      <img alt="Vedang Dadpe and Suraj Jha - Uber 53 LPA" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" src="assets/images/undated/placements/suraj-jha-vedang-dadpe.jpg">
                    </div>
                  </figure>
                </div>
                <div class="col-md-4">
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-2">Name : Vedang Dadpe</h3>
                    <p class="small text-secondary mb-0">
                      Class: B.Tech IT<br>
                      Company: Uber<br>
                      Package: 53 LPA
                    </p>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-2">Name : Suraj Jha</h3>
                    <p class="small text-secondary mb-0">
                      Class: B.Tech IT<br>
                      Company: Uber<br>
                      Package: 53 LPA
                    </p>
                  </div>
                </div>
              </div>
            </article>

            <article class="card border shadow-sm overflow-hidden">
              <div class="row g-0 align-items-center">
                <div class="col-md-4">
                  <figure class="aiml-gallery-card border-0 shadow-none rounded-0 h-100 mb-0" data-lightbox-src="assets/images/2021/placements/student-rahul-badgujar.jpg" data-lightbox-caption="Rahul Badgujar - Data Insights DWC LLC 36 LPA" tabindex="0" role="button" aria-label="View Rahul Badgujar offer">
                    <div class="ratio ratio-4x3">
                      <img alt="Rahul Badgujar - Data Insights DWC LLC 36 LPA" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" src="assets/images/2021/placements/student-rahul-badgujar.jpg">
                    </div>
                  </figure>
                </div>
                <div class="col-md-8">
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-2">Name : Rahul Badgujar</h3>
                    <p class="small text-secondary mb-0">
                      Class: BE IT B<br>
                      Company: Data Insights DWC LLC<br>
                      Package: 36 LPA
                    </p>
                  </div>
                </div>
              </div>
            </article>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chart-line" aria-hidden="true"></i> Placements
            </h2>
          </div>
          <div class="content-card-body">
            <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2024-25/placements/it-placement-graph-2024-25.jpg" data-lightbox-caption="Placements - Academic Year 2024-25" tabindex="0" role="button" aria-label="View Placement Graph 2024-25">
              <div class="p-3 bg-white text-center">
                <img alt="Placements - Academic Year 2024-25" class="img-fluid rounded mx-auto" loading="lazy" decoding="async" src="assets/images/2024-25/placements/it-placement-graph-2024-25.jpg">
              </div>
              <div class="aiml-gallery-caption d-flex justify-content-between align-items-center">
                <span>Placements - Academic Year 2024-25</span>
                <span class="small text-primary"><i class="fa-solid fa-magnifying-glass-plus me-1" aria-hidden="true"></i> Click to enlarge</span>
              </div>
            </figure>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> LIST of PLACEMENT
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <?php
              $placementPdfs = [
                ['assets/pdf/placement-list-2025-26.pdf', 'Academic Year : 2025-26'],
                ['assets/pdf/2024-25-placements-sem-i.pdf', 'Academic Year : 2024-25'],
                ['assets/pdf/2023-24-placements.pdf', 'Academic Year : 2023-24'],
                ['assets/pdf/2022-23placementsdiva.pdf', 'Academic Year : 2022-23 DIV A'],
                ['assets/pdf/2022-23placementsdivb.pdf', 'Academic Year : 2022-23 DIV B'],
                ['assets/pdf/2021-22placements.pdf', 'Academic Year : 2021-22'],
              ];
              foreach ($placementPdfs as $pdf): ?>
              <div class="col">
                <a class="pdf-card h-100" href="<?= pccoe_e($pdf[0]) ?>" rel="noopener noreferrer" target="_blank">
                  <div class="pdf-card-left">
                    <span class="pdf-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                    <div>
                      <span class="pdf-title d-block"><?= pccoe_e($pdf[1]) ?></span>
                      <span class="pdf-meta">View</span>
                    </div>
                  </div>
                  <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-download"></i></span>
                </a>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-user-graduate" aria-hidden="true"></i> Placements- MTech
            </h2>
          </div>
          <div class="content-card-body">
            <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2021-22/placements/mtech-placed.jpg" data-lightbox-caption="Placements - MTech Academic Year 2021-22" tabindex="0" role="button" aria-label="View MTech Placements">
              <div class="p-3 bg-white text-center">
                <img alt="Placements - MTech Academic Year 2021-22" class="img-fluid rounded mx-auto" loading="lazy" decoding="async" src="assets/images/2021-22/placements/mtech-placed.jpg">
              </div>
              <div class="aiml-gallery-caption d-flex justify-content-between align-items-center">
                <span>Placements - MTech Academic Year 2021-22</span>
                <span class="small text-primary"><i class="fa-solid fa-magnifying-glass-plus me-1" aria-hidden="true"></i> Click to enlarge</span>
              </div>
            </figure>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-handshake" aria-hidden="true"></i> Industry Associations/MOUs-
            </h2>
          </div>
          <div class="content-card-body">
            <ul class="text-secondary lh-relaxed mb-0">
              <li>Lila Poonawalla Foundation</li>
              <li>Secure Era Pvt.Ltd</li>
              <li>Pantech Solutions</li>
              <li>IIT Bombay Spoken tutorial Project</li>
              <li>Centre for Police Research</li>
              <li>Palo Alto Networks</li>
              <li>ATS Infotech Pvt.Ltd.</li>
              <li>AWS Academy</li>
              <li>Eduskills</li>
            </ul>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i> Facilities made available to the students
            </h2>
          </div>
          <div class="content-card-body">
            <ul class="text-secondary lh-relaxed mb-0">
              <li>Arranging Campus Interviews of various organizations for final year students for their recruitments.</li>
              <li>Arranging guest lectures of Eminent Personalities from Industry for career counseling.</li>
              <li>Co-ordination for Industrial visits arranged by various departments.</li>
              <li>Co-ordinations for arranging Technical Seminars, Arranging Mock Interviews, Written Test &amp; Group Discussion for the final year students.</li>
            </ul>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
