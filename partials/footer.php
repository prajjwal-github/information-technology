<?php
require_once __DIR__ . '/../includes/config.php';
$extraFooterScripts = $extraFooterScripts ?? '';
?>
<!-- #17. STICKY RIGHT-SIDE QUICK ACCESS SOCIAL BAR -->
<aside class="pccoe-quick-access-bar" aria-label="Quick Social Access">
  <?php foreach ($SOCIAL_LINKS as $soc): ?>
    <a href="<?= pccoe_e($soc['href']) ?>" target="_blank" rel="noopener noreferrer"
       class="quick-access-link <?= pccoe_e($soc['id']) ?>" aria-label="<?= pccoe_e($soc['label']) ?>">
      <i class="<?= pccoe_e($soc['icon']) ?>" aria-hidden="true"></i>
    </a>
  <?php endforeach; ?>
</aside>

<!-- #17. MASTER INSTITUTIONAL FOOTER -->
<footer class="site-master-footer">
  <div class="footer-main-body">
    <div class="container">
      <div class="row g-4 footer-columns-grid">

        <!-- Column 1: Logo & Direct Contacts -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-counter-wrap">
            <a href="index.php" class="footer-brand-logo-link" title="Department of Information Technology, PCCOE">
              <img src="assets/images/common/logo/pccoe-logo.webp" alt="PCCOE Logo" class="footer-logo-img img-fluid">
            </a>
          </div>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              <span>Near Akurdi Railway Station Road, Sector No. 26, Pradhikaran, Nigdi, Pimpri, Maharashtra 411044</span>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-envelope" aria-hidden="true"></i>
              <a href="mailto:<?= pccoe_e(DEPT_EMAIL) ?>"><?= pccoe_e(DEPT_EMAIL) ?></a>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <a href="tel:02027600061"><?= pccoe_e(DEPT_PHONE) ?></a>
            </li>
          </ul>
        </div>

        <!-- Column 2: Department Navigation -->
        <div class="col-lg-3 col-md-6">
          <ul class="footer-nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer">About PCCOE</a></li>
            <li><a href="http://pcet.org.in/" target="_blank" rel="noopener noreferrer">About PCET</a></li>
            <li><a href="contact.php">Contact us</a></li>
          </ul>
        </div>

        <!-- Column 3: Important Regulatory Links -->
        <div class="col-lg-3 col-md-6">
          <ul class="footer-nav-menu">
            <li><a href="#" class="footer-menu-heading">Important Links</a></li>
            <li><a href="http://www.unipune.ac.in/" target="_blank" rel="noopener noreferrer">Savitribai Phule Pune University</a></li>
            <li><a href="https://www.aicte-india.org/" target="_blank" rel="noopener noreferrer">All India Council for Technical Education</a></li>
          </ul>
        </div>

        <!-- Column 4: Location Map -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-location-title">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i> LOCATION
          </div>
          <div class="footer-map-container ratio ratio-16x9">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15121.091343874179!2d73.75136151258685!3d18.651748851481713!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2b9e76c8fa205%3A0x1b210131915734fd!2sPCCOE%20-%20Pimpri%20Chinchwad%20College%20Of%20Engineering!5e0!3m2!1sen!2sin!4v1755593614754!5m2!1sen!2sin"
              title="PCCOE Akurdi Campus Map Location"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Slim Dark Legal Bar -->
  <div class="footer-bottom-strip">
    <div class="container footer-bottom-inner">
      <div><span>Copyright @ 2026 Pimpri Chinchwad College of Engineering <strong>(PCCOE)</strong></span></div>
      <div><span>Designed &amp; Developed by <a href="http://pcet.org.in/digital-marketing-team/" target="_blank" rel="noopener noreferrer" class="team-badge-link">Digital Marketing Team, PCET</a></span></div>
    </div>
  </div>
</footer>

<!-- Shared Compact Lightbox Modal (#16 / #34) -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-labelledby="lightboxTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered lightbox-dialog">
    <div class="modal-content overflow-hidden">
      <div class="modal-header py-2 px-3 bg-navy-gradient border-0">
        <h5 class="modal-title fs-6 fw-bold mb-0 text-white" id="lightboxTitle">Image Preview</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-2 bg-light text-center">
        <img id="lightboxImage" src="assets/images/common/logo/pccoe-logo.webp" alt="Zoomed preview" class="lightbox-image-preview rounded">
      </div>
    </div>
  </div>
</div>

<!-- Back to Top Button -->
<button type="button" class="back-to-top-btn" title="Back to top" aria-label="Back to top">
  <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
</button>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=<?= pccoe_e(ASSET_VERSION) ?>"></script>
<script src="assets/js/main.js?v=<?= pccoe_e(ASSET_VERSION) ?>"></script>
<?= $extraFooterScripts ?>
</body>
</html>
