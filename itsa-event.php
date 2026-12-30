<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'ITSA Events | PCCOE Information Technology';
$pageDescription = 'ITSA Events - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'ITSA Events, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'ITSA Events';
$breadcrumbs = ['Student Corner', 'ITSA Events'];
$sidebarSection = 'student';
$activePage = 'student-dev-welfare.php';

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
              <i class="fa-solid fa-users" aria-hidden="true"></i> ITSA
            </h2>
          </div>
          <div class="content-card-body">
            <div class="accordion pccoe-accordion" id="itsaTeamAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="itsaTeamHeading1">
                  <button aria-controls="itsaTeamCollapse1" aria-expanded="true" class="accordion-button" data-bs-target="#itsaTeamCollapse1" data-bs-toggle="collapse" type="button">
                    ITSA CORE TEAM
                  </button>
                </h3>
                <div aria-labelledby="itsaTeamHeading1" class="accordion-collapse collapse show" data-bs-parent="#itsaTeamAccordion" id="itsaTeamCollapse1">
                  <div class="accordion-body">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 text-center">
                      <?php
                      $itsaTeam = [
                        ['assets/images/common/itsa-event/faculty-tanuja-patankar.webp', 'Mrs. Tanuja Patankar', '(SDW Co-ordinator)'],
                        ['assets/images/common/itsa-event/faculty-shradha-tawade.webp', 'Mrs. Shradha Tawade', '(ITSA Coordinator)'],
                        ['assets/images/undated/itsa-event/trijal-katti.webp', 'Trijal Katti', '(President)'],
                        ['assets/images/undated/itsa-event/viraj-pathare.webp', 'Viraj Pathare', 'ITSA Vice President'],
                        ['assets/images/undated/itsa-event/mandar-patil.webp', 'Mandar Patil', 'ITSA Secretary'],
                        ['assets/images/undated/itsa-event/prajjwal-singh.webp', 'Prajjwal Singh', 'ITSA Treasurer'],
                        ['assets/images/undated/itsa-event/nishtha-parve.webp', 'Nishtha Parve', 'Sponsorship and Budget Lead'],
                        ['assets/images/undated/itsa-event/atharva-vikhe.webp', 'Atharva Vikhe', 'Sponsorship and Budget Co-Lead'],
                        ['assets/images/undated/itsa-event/ayush-chandwadkar.webp', 'Ayush Chandwadkar', 'Event Management Lead'],
                        ['assets/images/undated/itsa-event/saleha-shaikh.webp', 'Saleha Shaikh', 'Event Management Lead'],
                        ['assets/images/undated/itsa-event/kaumudi-gite.webp', 'Kaumudi Gite', 'Event Management Co-Lead'],
                        ['assets/images/undated/itsa-event/shriya-amilkanthwar.webp', 'Shriya Amilkanthwar', 'Event Documentation Lead'],
                        ['assets/images/undated/itsa-event/khushi-fulwani.webp', 'Khushi Fulwani', 'Publicity and Social Media Lead'],
                        ['assets/images/undated/itsa-event/aniket-gawande.webp', 'Aniket Gawande', 'Technical Team Lead'],
                        ['assets/images/undated/itsa-event/nikita-patil.webp', 'Nikita Patil', 'Technical Team Co-Lead'],
                        ['assets/images/undated/itsa-event/yashodhan-suryawanshi.webp', 'Yashodhan Suryawanshi', 'Webmasters Team Lead'],
                        ['assets/images/undated/itsa-event/shraddha-khalikar.webp', 'Shraddha Khalikar', 'NSS Lead'],
                        ['assets/images/undated/itsa-event/vishal-ganbote.webp', 'Vishal Ganbote', 'NSS Co-Lead'],
                        ['assets/images/undated/itsa-event/shrejal-bhardwaj.webp', 'Shrejal Bhardwaj', 'ISR Lead'],
                        ['assets/images/undated/itsa-event/reeya-patidar.webp', 'Reeya Patidar', 'Art Circle Lead'],
                        ['assets/images/undated/itsa-event/siddhesh-parkar.webp', 'Siddhesh Parkar', 'Sports Lead'],
                        ['assets/images/undated/itsa-event/sarthak-bhandari.webp', 'Sarthak Bhandari', 'Sports Co-Lead'],
                        ['assets/images/undated/itsa-event/sarang-kolekar.webp', 'Sarang Kolekar', 'Logistics Lead'],
                        ['assets/images/undated/itsa-event/om-shete.webp', 'Om Shete', 'Logistics Lead'],
                        ['assets/images/undated/itsa-event/shravani-patil.webp', 'Shravani Patil', 'Design Lead'],
                        ['assets/images/undated/itsa-event/abiral-subedi.webp', 'Abiral Subedi', 'Higher Studies and CDPC'],
                      ];
                      foreach ($itsaTeam as $member): ?>
                      <div class="col">
                        <article class="faculty-card profile-card h-100 text-center">
                          <div class="profile-photo-wrap">
                            <img class="profile-photo" alt="<?= pccoe_e($member[1]) ?>" loading="lazy" decoding="async" src="<?= pccoe_e($member[0]) ?>">
                          </div>
                          <h4 class="faculty-card-name"><?= pccoe_e($member[1]) ?></h4>
                          <p class="faculty-card-desig mb-0"><?= pccoe_e($member[2]) ?></p>
                        </article>
                      </div>
                      <?php endforeach; ?>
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
              <i class="fa-solid fa-calendar-week" aria-hidden="true"></i> ITSA Events
            </h2>
          </div>
          <div class="content-card-body d-flex flex-column gap-4">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 text-center">
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="https://itsa-pccoe.pages.dev/" rel="noopener noreferrer" target="_blank">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="ITSA Website" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/undated/itsa-event/itsa-induction.png">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-2">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">ITSA Website</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="assets/pdf/praxis-report-2025.pdf" rel="noopener noreferrer" target="_blank">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="Paxis 2025" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/2025/itsa-event/paxis-2025-logo.png">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-2">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">Paxis 2025</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="assets/pdf/marathi-bhasha-divas-report.pdf" rel="noopener noreferrer" target="_blank">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="अक्षरधारा" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/undated/itsa-event/akshardhara-marathi-bhasha-divas.png">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-2">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">अक्षरधारा</h3>
                    </div>
                  </article>
                </a>
              </div>
              <div class="col">
                <a class="text-decoration-none d-block h-100" href="assets/pdf/itsa-induction-2025.pdf" rel="noopener noreferrer" target="_blank">
                  <article class="card h-100 border shadow-sm overflow-hidden">
                    <div class="p-3 bg-light">
                      <div class="ratio ratio-16x9 bg-white">
                        <img alt="ITSA Induction" class="w-100 h-100 object-fit-contain p-2" loading="lazy" decoding="async" src="assets/images/2025/itsa-event/tech-plus-2025.jpg">
                      </div>
                    </div>
                    <div class="card-body bg-white border-top py-2">
                      <h3 class="h6 fw-bold text-navy-dark mb-0">ITSA Induction</h3>
                    </div>
                  </article>
                </a>
              </div>
            </div>

            <div>
              <h3 class="h6 fw-bold text-navy-dark text-uppercase mb-3">Gallery</h3>
              <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                <?php
                $itsaGallery = [
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-01.jpg',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-02.jpg',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-03.webp',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-04.jpg',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-05.jpg',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-06.jpg',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-07.jpg',
                  'assets/images/undated/itsa-event/marathi-bhasha-divas-08.jpg',
                  'assets/images/undated/itsa-event/innoveda.webp',
                  'assets/images/undated/itsa-event/iot-workshop.webp',
                ];
                foreach ($itsaGallery as $src): ?>
                <div class="col">
                  <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="<?= pccoe_e($src) ?>" data-lightbox-caption="ITSA Events" tabindex="0" role="button" aria-label="View ITSA Event photo">
                    <div class="ratio ratio-4x3">
                      <img alt="ITSA Events" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" src="<?= pccoe_e($src) ?>">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </figure>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
