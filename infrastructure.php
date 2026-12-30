<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Infrastructure | PCCOE Information Technology';
$pageDescription = 'Infrastructure - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Infrastructure, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Infrastructure';
$breadcrumbs = ['Facilities', 'Infrastructure'];
$sidebarSection = 'facilities';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Facilities Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-computer" aria-hidden="true"></i> laboratories
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/machine-learning-laboratory.jpg" data-lightbox-caption="Machine Learning Laboratory" tabindex="0" role="button" aria-label="View Machine Learning Laboratory">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/machine-learning-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Machine Learning Laboratory</h3>
                    <p class="small text-secondary mb-0">Subjects Taught: CNSL-I, PC-I,MML</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 30, Investment: 12.71 Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/project-laboratory.jpg" data-lightbox-caption="Project Laboratory" tabindex="0" role="button" aria-label="View Project Laboratory">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/project-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Project Laboratory</h3>
                    <p class="small text-secondary mb-0">Subjects : CL-VII, PROJECTWORK</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 29, Investment: 10 Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/cloud-computing-laboratory.jpg" data-lightbox-caption="Cloud Computing Laboratory" tabindex="0" role="button" aria-label="View Cloud Computing Laboratory">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/cloud-computing-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Cloud Computing Laboratory</h3>
                    <p class="small text-secondary mb-0">Subjects Taught: OOPL, DSBDL, CPPS-I</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 16, Investment: 5.36 Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/web-development-laboratory.jpg" data-lightbox-caption="Web Development Laboratory" tabindex="0" role="button" aria-label="View Web Development Laboratory">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/web-development-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Web Development Laboratory</h3>
                    <p class="small text-secondary mb-0">Subjects Taught: FPL PCI WD, WADL, CPPS-I</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 32, Investment: 8.48Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/foss-laboratory.jpg" data-lightbox-caption="FOSS Laboratory" tabindex="0" role="button" aria-label="View FOSS Laboratory">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/foss-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">FOSS Laboratory</h3>
                    <p class="small text-secondary mb-0">Subjects Taught: DSA, CPPS-I,<br> PCI WD</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 26, Investment: 8.36 Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/research-laboratory.jpg" data-lightbox-caption="Research Laboratory" tabindex="0" role="button" aria-label="View Research Laboratory">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/research-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Research Laboratory</h3>
                    <p class="small text-secondary mb-0">Subjects Taught: CPPS-I, PROF.CORE-I</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 9 Workstation and 1 server,Investment: 10.62 Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/data-structures-algorithms-laboratory.jpg" data-lightbox-caption="Data Structures &amp; Algorithms" tabindex="0" role="button" aria-label="View Data Structures &amp; Algorithms">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/data-structures-algorithms-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Data Structures &amp; Algorithms</h3>
                    <p class="small text-secondary mb-0">Subjects Taught: OOPL,ELE-III LAB</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 25, Investment:11.34Lacs</div>
                </article>
              </div>
              <div class="col">
                <article class="card h-100 border shadow-sm overflow-hidden">
                  <div class="aiml-gallery-card border-0 shadow-none rounded-0" data-lightbox-src="assets/images/common/infrastructure/microprocessor-and-iot-laboratory.jpg" data-lightbox-caption="Microprocessor &amp;IoT" tabindex="0" role="button" aria-label="View Microprocessor &amp;IoT">
                    <div class="aiml-gallery-thumb">
                      <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/microprocessor-and-iot-laboratory.jpg">
                      <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3 class="h6 fw-bold text-navy-dark mb-1">Microprocessor &amp;IoT</h3>
                    <p class="small text-secondary mb-0">Subjects : CPPSI, DSAL, MML, CNSL</p>
                  </div>
                  <div class="card-footer bg-light text-muted small">PCs: 20, Kits: 85 ,Investment: 11.8 Lacs</div>
                </article>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chalkboard" aria-hidden="true"></i> classrooms
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/common/infrastructure/classroom-5209cr.jpg" data-lightbox-caption="5209CR" tabindex="0" role="button" aria-label="View 5209CR">
                  <div class="aiml-gallery-thumb">
                    <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/classroom-5209cr.jpg">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">5209CR</figcaption>
                </figure>
              </div>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/common/infrastructure/classroom-5204cr.jpg" data-lightbox-caption="5204CR" tabindex="0" role="button" aria-label="View 5204CR">
                  <div class="aiml-gallery-thumb">
                    <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/classroom-5204cr.jpg">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">5204CR</figcaption>
                </figure>
              </div>
              <div class="col">
                <figure class="aiml-gallery-card h-100 mb-0" data-lightbox-src="assets/images/common/infrastructure/classroom-5303cr.jpg" data-lightbox-caption="5303CR" tabindex="0" role="button" aria-label="View 5303CR">
                  <div class="aiml-gallery-thumb">
                    <img alt="Infrastructure" loading="lazy" decoding="async" src="assets/images/common/infrastructure/classroom-5303cr.jpg">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                  <figcaption class="aiml-gallery-caption">5303CR</figcaption>
                </figure>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-microchip" aria-hidden="true"></i> Specialized Hardware Devices for Research
            </h2>
          </div>
          <div class="content-card-body">
            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0">
                <thead>
                  <tr>
                    <th scope="col">Sr.No</th>
                    <th scope="col">Description</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="fw-bold">1</td>
                    <td>Palm Print Scanner (10 finger print scanner)</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">2</td>
                    <td>Finger Print Scanner (Thumb Scanner)</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">3</td>
                    <td>Dual IRIS Scanner</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">4</td>
                    <td>Dynamic Signature Scanner</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">5</td>
                    <td>Video Capture Device</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">6</td>
                    <td>Video camera with tripod</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">7</td>
                    <td>Raspberry Pi Kits (Quantity-10)</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">8</td>
                    <td>DSLR Camera</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">9</td>
                    <td>Digital Trainer Kits</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
