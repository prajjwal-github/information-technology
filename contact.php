<?php
$pageTitle = 'Contact | PCCOE Information Technology';
$pageDescription = 'Contact - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$bannerTitle = 'Contact';
$breadcrumbs = ['Contact'];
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
              <i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact us
            </h2>
          </div>
          <div class="content-card-body">
            <div class="text-center mb-4">
              <h3 class="h4 fw-bold text-navy-dark mb-2">Contact us</h3>
              <p class="text-secondary mb-0">
                Do you have any questions? Please do not hesitate
                to contact us directly. Our team will come back to you within
                a matter of hours to help you.
              </p>
            </div>

            <div class="row g-4 align-items-start">
              <div class="col-lg-7">
                <form id="contact-form" method="POST" class="row g-3 p-3 border rounded-3 bg-white">
                  <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Your name</label>
                    <input class="form-control" id="name" name="name" type="text">
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Your email</label>
                    <input class="form-control" id="email" name="email" type="text">
                  </div>
                  <div class="col-12">
                    <label for="subject" class="form-label fw-semibold small">Subject</label>
                    <input class="form-control" id="subject" name="subject" type="text">
                  </div>
                  <div class="col-12">
                    <label for="message" class="form-label fw-semibold small">Your message</label>
                    <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                  </div>
                  <div class="col-12">
                    <button class="btn btn-primary fw-semibold px-4" name="send" type="submit">
                      <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Send
                    </button>
                  </div>
                  <div class="col-12 mt-2" id="contactStatus" aria-live="polite"></div>
                </form>
              </div>

              <div class="col-lg-5">
                <!-- #26 Contact Channels List -->
                <div class="pccoe-contact-list">
                  <div class="pccoe-contact-item">
                    <span class="pccoe-contact-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
                    <div>
                      <h4 class="h6 fw-bold text-navy-dark mb-1">Location</h4>
                      <p class="small text-secondary mb-0">India</p>
                    </div>
                  </div>
                  <div class="pccoe-contact-item">
                    <span class="pccoe-contact-icon"><i class="fas fa-phone" aria-hidden="true"></i></span>
                    <div>
                      <h4 class="h6 fw-bold text-navy-dark mb-1">Phone</h4>
                      <p class="small mb-0"><a href="tel:02027653168" class="fw-semibold text-decoration-none">020-27653168-116</a></p>
                    </div>
                  </div>
                  <div class="pccoe-contact-item">
                    <span class="pccoe-contact-icon"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                    <div>
                      <h4 class="h6 fw-bold text-navy-dark mb-1">Email</h4>
                      <p class="small mb-0"><a href="mailto:Pccoeitdept@gmail.com" class="fw-semibold text-decoration-none">Pccoeitdept@gmail.com</a></p>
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

<?php
$extraFooterScripts = <<<'HTML'
<script>
(function () {
  var form = document.getElementById('contact-form');
  var status = document.getElementById('contactStatus');
  if (!form || !status) return;
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var name = (document.getElementById('name').value || '').trim();
    var email = (document.getElementById('email').value || '').trim();
    var subject = (document.getElementById('subject').value || '').trim() || 'IT Department Enquiry';
    var message = (document.getElementById('message').value || '').trim();
    if (!name || !email || !message) {
      status.innerHTML = '<div class="alert alert-warning mb-0">Please fill in your name, email, and message.</div>';
      return;
    }
    var mailto = 'mailto:Pccoeitdept@gmail.com?subject=' + encodeURIComponent(subject) +
      '&body=' + encodeURIComponent('From: ' + name + ' (' + email + ')\n\n' + message);
    status.innerHTML = '<div class="alert alert-info mb-0">Static site notice: Please send your message directly via your mail client (<a href="' + mailto + '">open email draft to Pccoeitdept@gmail.com</a>).</div>';
  });
})();
</script>
HTML;
include __DIR__ . '/partials/footer.php';
?>
