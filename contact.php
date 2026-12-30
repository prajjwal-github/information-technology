<?php
require_once __DIR__ . '/includes/bootstrap.php';
ensure_session();

$pageTitle       = 'Contact | PCCOE Information Technology';
$pageDescription = 'Contact - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords    = 'Contact, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle     = 'Contact';
$breadcrumbs     = ['Contact'];
$sidebarSection  = 'activities';

$contactEmail  = DEPT_EMAIL;
$formRecipient = $contactEmail;

$formData = [
    'name'    => '',
    'email'   => '',
    'subject' => '',
    'phone'   => '',
    'message' => '',
];
$contactErrors = [];
$contactFlash  = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    foreach ($formData as $field => $default) {
        $value = $_POST[$field] ?? '';
        if (!is_string($value) || strpos($value, "\0") !== false || !preg_match('//u', $value)) {
            $contactErrors[] = 'Invalid form field. Please check your submission.';
            continue;
        }
        $formData[$field] = trim($value);
    }
    $honeypot       = $_POST['website'] ?? '';
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (!verify_csrf_token(is_string($submittedToken) ? $submittedToken : null)) {
        $contactErrors[] = 'Your session expired or the security token was invalid. Please reload and try again.';
    } elseif ($honeypot !== '') {
        $_SESSION['contact_flash'] = [
            'type'    => 'success',
            'message' => 'Thank you for contacting the Department of Information Technology. Your inquiry has been received.',
        ];
        header('Location: contact.php#itContactForm');
        exit;
    } else {
        if (utf8_strlen($formData['name']) < 2 || utf8_strlen($formData['name']) > 100) {
            $contactErrors[] = 'Please enter your full name (2 to 100 characters).';
        }
        $validEmail = filter_var($formData['email'], FILTER_VALIDATE_EMAIL);
        if ($validEmail === false) {
            $contactErrors[] = 'Please enter a valid email address.';
        }
        if (utf8_strlen($formData['subject']) < 2 || utf8_strlen($formData['subject']) > 150) {
            $contactErrors[] = 'Please enter a subject (2 to 150 characters).';
        }
        if ($formData['phone'] !== '' && !preg_match('/^[0-9+ ()\-]{7,18}$/', $formData['phone'])) {
            $contactErrors[] = 'Please enter a valid 7 to 15 digit phone number.';
        }
        if (utf8_strlen($formData['message']) < 5 || utf8_strlen($formData['message']) > 3000) {
            $contactErrors[] = 'Please enter a message (at least 5 characters).';
        }

        if (empty($contactErrors) && $validEmail !== false) {
            $cleanSubject = preg_replace('/[\r\n]+/', ' ', $formData['subject']);
            $cleanName    = preg_replace('/[\r\n]+/', ' ', $formData['name']);
            $cleanPhone   = preg_replace('/[\r\n]+/', ' ', $formData['phone']);
            $safeEmail    = str_replace(["\r", "\n"], '', $validEmail);

            $headers = implode("\r\n", [
                'From: PCCOE IT Portal <no-reply@it.pccoepune.com>',
                'Reply-To: ' . $safeEmail,
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
            ]);

            $body = "Name: {$cleanName}\n"
                . "Email: {$safeEmail}\n"
                . "Phone: " . ($cleanPhone !== '' ? $cleanPhone : 'Not provided') . "\n\n"
                . "Message:\n{$formData['message']}\n";

            $sent = function_exists('mail')
                && mail($formRecipient, '[PCCOE IT Contact] ' . $cleanSubject, $body, $headers);
            if ($sent) {
                $_SESSION['contact_flash'] = [
                    'type'    => 'success',
                    'message' => 'Thank you! Your message has been sent. We will respond shortly.',
                ];
            } else {
                $_SESSION['contact_flash'] = [
                    'type'    => 'warning',
                    'message' => 'Your inquiry was validated, but the server mail service is currently unavailable. Please email ' . $contactEmail . ' directly.',
                ];
            }
            header('Location: contact.php#itContactForm');
            exit;
        }
    }
}

$csrfToken = csrf_token();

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
                <?php if (is_array($contactFlash)): ?>
                  <div aria-live="polite" class="alert alert-<?= e($contactFlash['type'] ?? 'info') ?> mb-3 small" role="alert">
                    <i class="fa-solid <?= ($contactFlash['type'] ?? '') === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> me-2" aria-hidden="true"></i><?= e($contactFlash['message'] ?? '') ?>
                  </div>
                <?php endif; ?>
                <?php if (!empty($contactErrors)): ?>
                  <div aria-live="polite" class="alert alert-danger mb-3 small" role="alert">
                    <ul class="mb-0 ps-3">
                      <?php foreach ($contactErrors as $err): ?>
                        <li><?= e($err) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <form action="contact.php" id="itContactForm" method="post" class="row g-3 p-3 border rounded-3 bg-white">
                  <input name="csrf_token" type="hidden" value="<?= e($csrfToken) ?>">
                  <div aria-hidden="true" class="visually-hidden">
                    <label for="contactWebsite">Website</label>
                    <input autocomplete="off" id="contactWebsite" name="website" tabindex="-1" type="text" value="">
                  </div>
                  <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Your name</label>
                    <input class="form-control" id="name" name="name" required type="text" value="<?= e($formData['name']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Your email</label>
                    <input class="form-control" id="email" name="email" required type="email" value="<?= e($formData['email']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label for="subject" class="form-label fw-semibold small">Subject</label>
                    <input class="form-control" id="subject" name="subject" required type="text" value="<?= e($formData['subject']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small">Phone Number (Optional)</label>
                    <input class="form-control" id="phone" name="phone" pattern="[0-9+ ()\-]{7,18}" placeholder="+91 XXXXX XXXXX" title="Enter a valid 7 to 15 digit phone number" type="tel" value="<?= e($formData['phone']) ?>">
                  </div>
                  <div class="col-12">
                    <label for="message" class="form-label fw-semibold small">Your message</label>
                    <textarea class="form-control" id="message" name="message" required rows="3"><?= e($formData['message']) ?></textarea>
                  </div>
                  <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <button class="btn btn-primary fw-semibold px-4" name="send" type="submit">
                      <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Send
                    </button>
                    <a class="small fw-semibold text-decoration-none text-break" href="mailto:<?= e($contactEmail) ?>?subject=IT%20Department%20Inquiry">
                      <i class="fa-solid fa-envelope me-1" aria-hidden="true"></i><?= e($contactEmail) ?>
                    </a>
                  </div>
                </form>
              </div>

              <div class="col-lg-5">
                <!-- #26 Contact Channels List -->
                <div class="pccoe-contact-list h-100 justify-content-center">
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
                      <p class="small mb-0"><a href="mailto:<?= e($contactEmail) ?>" class="fw-semibold text-decoration-none text-break"><?= e($contactEmail) ?></a></p>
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
