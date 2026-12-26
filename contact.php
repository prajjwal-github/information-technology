<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Contact | PCCOE Information Technology</title>
  <meta name="description" content="Contact - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.">
  <meta name="theme-color" content="#035a91">
  <link rel="icon" type="image/png" href="assets/images/common/logo/favicon-32x32.png">

  <!-- Fonts and icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">

  <!-- Shared Design System & Component Styles -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Shared Site Header & Navigation -->
  <div data-pccoe-header></div>

  <!-- Page Header Banner -->
  <section class="page-header-banner" aria-label="Page Title and Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="index.php"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current-page">Contact</span>
      </nav>
      <h1 class="page-title">Contact</h1>
      <p class="page-subtitle">Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.</p>
    </div>
  </section>

  <!-- Main Content with Sidebar -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4" aria-label="Activities Navigation">
        <div>
          <div data-pccoe-sidebar="activities"></div>
          <div data-pccoe-video></div>
        </div>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <div class="col-lg-9 col-md-8">
<div class="card shadow-sm border-0 mb-4 overflow-hidden">
<h2 class="card-header text-uppercase bg-info text-white py-3 px-4 m-0 h6">Contact us</h2>
<div class="card-body">
<section class="mb-4">
<h2 class="h1-responsive font-weight-bold text-center my-4">Contact us</h2>
<p class="text-center w-responsive mx-auto mb-5">Do you have any questions? Please do not hesitate
                to contact us directly. Our team will come back to you within
                a matter of hours to help you.</p>
<div class="row g-3">
<div class="col-md-9 mb-md-0 mb-5">
<form id="contact-form" method="POST">
<div class="row g-3">
<div class="col-md-6">
<div class="md-form mb-0">
<label for="name">Your name</label>
<input class="form-control" id="name" name="name" type="text">
</div>
</div>
<div class="col-md-6">
<div class="md-form mb-0">
<label for="email">Your email</label>
<input class="form-control" id="email" name="email" type="text">
</div>
</div>
</div>
<div class="row g-3">
<div class="col-md-12">
<div class="md-form mb-0">
<label for="subject">Subject</label>
<input class="form-control" id="subject" name="subject" type="text">
</div>
</div>
</div>
<div class="row g-3">
<div class="col-md-12">
<div class="md-form">
<label for="message">Your message</label>
<textarea class="form-control md-textarea" id="message" name="message" rows="2" type="text"></textarea>
</div>
</div>
</div>
<br>
<div class="text-center text-md-left">
<button class="btn btn-info" name="send" type="submit">Send</button>
</div>
<br>
<div class="status mt-3" id="contactStatus" aria-live="polite">
</div>
</form></div>
<div class="col-md-3 text-center">
<ul class="list-unstyled mb-0">
<li><i class="fas fa-map-marker-alt fa-2x" onmouseout="this.style.color=&#x27;black&#x27;; " onmouseover="this.style.color=&#x27;#dc3545&#x27;;"></i>
<p>India</p>
</li>
<li><i class="fas fa-phone mt-4 fa-2x" onmouseout="this.style.color=&#x27;black&#x27;; " onmouseover="this.style.color=&#x27;#dc3545&#x27;;"></i>
<p>020-27653168-116</p>
</li>
<li><i class="fas fa-envelope mt-4 fa-2x" onmouseout="this.style.color=&#x27;black&#x27;; " onmouseover="this.style.color=&#x27;#dc3545&#x27;;"></i>
<p>Pccoeitdept@gmail.com</p>
</li>
</ul>
</div>
</div>
</section>
</div>
</div>
      </div>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </main>

  <!-- Shared Master Footer & Back to Top -->
  <div data-pccoe-footer></div>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/site-components.js"></script>
  <script src="assets/js/main.js"></script>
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
</body>
</html>
