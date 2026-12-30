<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Library | PCCOE Information Technology';
$pageDescription = 'Library - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Library, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Library';
$breadcrumbs = ['Facilities', 'Library'];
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
              <i class="fa-solid fa-book-open-reader" aria-hidden="true"></i> General Rules
            </h2>
          </div>
          <div class="content-card-body">
            <ol class="lh-loose text-secondary fw-semibold mb-0 d-flex flex-column gap-2">
              <li>The students must carry their Identity cards to the library.</li>
              <li>Renewal of the books is mandatory for students on or before due date.</li>
              <li>Use of mobile phone in the library is prohibited.</li>
              <li>Silence has to observed in the library.</li>
              <li>Avoid making pencil/pen marks, underlining, scribbling and tearing pages in the books/journals.</li>
              <li>On leaving the Library, users are required to show books and other items being taken out of the Library.</li>
              <li>Consumption of food is not permitted in the Library.</li>
              <li>Consult the Library staff on duty for any other information, suggestions and issues.</li>
              <li>Open during 09:00am to 05:00pm from Monday to Friday.</li>
            </ol>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
