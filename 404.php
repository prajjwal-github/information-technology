<?php
http_response_code(404);
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = '404 Page Not Found | PCCOE Information Technology';
$pageDescription = 'Page not found - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords    = '404, Page Not Found, PCCOE Information Technology, PCCOE Pune';
$pageRobots      = 'noindex';
$pageNoCanonical = true;
$pageNoOg        = true;
$bannerTitle     = '404 — Page Not Found';
$bannerSubtitle  = 'The requested department page or document could not be located on this server.';
$breadcrumbs     = ['404 Not Found'];
$sidebarSection  = '';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main 404 Recovery Content -->
  <main class="container py-5 main-content-stream" id="main-content" tabindex="-1">
    <section class="content-block-card text-center py-5 px-3">
      <div class="mb-3 display-4 text-navy">
        <i class="fa-solid fa-compass" aria-hidden="true"></i>
      </div>
      <h2 class="h4 fw-bold text-navy-dark mb-3">Return to Department Resources</h2>
      <p class="text-secondary mx-auto mb-4 col-md-8">
        The link you followed may have been moved or renamed. Use the department navigation or the shortcuts below to locate academic programs, faculty profiles, labs, and notices.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <a class="btn btn-primary px-4 py-2 fw-semibold" href="index.php">
          <i class="fa-solid fa-house me-2" aria-hidden="true"></i>Back to Home
        </a>
        <a class="btn btn-outline-primary px-4 py-2 fw-semibold" href="faculty-profile.php">
          <i class="fa-solid fa-users me-2" aria-hidden="true"></i>Faculty Directory
        </a>
        <a class="btn btn-outline-secondary px-4 py-2 fw-semibold" href="contact.php">
          <i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Contact Department
        </a>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
