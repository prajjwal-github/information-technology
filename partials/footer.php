<?php
require_once __DIR__ . '/../includes/config.php';
$extraFooterScripts = $extraFooterScripts ?? '';
?>
<!-- #17. MASTER INSTITUTIONAL FOOTER (Matches AIML & ENTC Shell) -->
<footer class="site-master-footer" role="contentinfo">
  <div class="footer-main-body">
    <div class="container">
      <div class="row g-4 footer-columns-grid">

        <!-- Column 1: Direct Contacts & Social Links -->
        <div class="col-12 col-lg-3 col-md-6 footer-col footer-col-contact">
          <div class="footer-location-title">
            <i class="fa-solid fa-address-book" aria-hidden="true"></i> GET IN TOUCH
          </div>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              <span>Near Akurdi Railway Station Road, Sector No. 26, Pradhikaran, Nigdi, Pimpri, Maharashtra 411044</span>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <a href="tel:02027600061"><?= pccoe_e(DEPT_PHONE) ?></a>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-envelope" aria-hidden="true"></i>
              <a href="mailto:<?= pccoe_e(DEPT_EMAIL) ?>"><?= pccoe_e(DEPT_EMAIL) ?></a>
            </li>
          </ul>
          <div class="footer-social-group mt-3" aria-label="PCCOE Social Media Links">
            <?php foreach ($SOCIAL_LINKS as $soc): ?>
              <a href="<?= pccoe_e($soc['href']) ?>" target="_blank" rel="noopener noreferrer"
                 class="footer-social-link" title="<?= pccoe_e($soc['label']) ?>" aria-label="<?= pccoe_e($soc['label']) ?>">
                <i class="<?= pccoe_e($soc['icon']) ?>" aria-hidden="true"></i>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Column 2: Important Links -->
        <div class="col-12 col-lg-3 col-md-6 footer-col">
          <ul class="footer-nav-menu">
            <li><a href="#" class="footer-menu-heading">Important Links</a></li>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Department</a></li>
            <li><a href="faculty-profile.php">Faculty Profile</a></li>
            <li><a href="btechsyllabus.php">Syllabus</a></li>
            <li><a href="placements.php">Placements</a></li>
            <li><a href="contact.php">Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 3: Quick Links -->
        <div class="col-12 col-lg-3 col-md-6 footer-col">
          <ul class="footer-nav-menu">
            <li><a href="#" class="footer-menu-heading">Quick Links</a></li>
            <li><a href="http://www.pccoepune.com/best-engineering-college-in-akurdi.php" target="_blank" rel="noopener noreferrer">About PCCOE</a></li>
            <li><a href="http://pcet.org.in/" target="_blank" rel="noopener noreferrer">About PCET</a></li>
            <li><a href="http://www.unipune.ac.in/" target="_blank" rel="noopener noreferrer">Savitribai Phule Pune University</a></li>
            <li><a href="https://www.aicte-india.org/" target="_blank" rel="noopener noreferrer">All India Council for Technical Education</a></li>
            <li><a href="http://www.pccoepune.com/nirf.php" target="_blank" rel="noopener noreferrer">NIRF</a></li>
          </ul>
        </div>

        <!-- Column 4: Location Map -->
        <div class="col-12 col-lg-3 col-md-6 footer-col footer-col-map">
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

      <div class="footer-useful-links text-center">
        <p class="mb-0">
          <strong>Useful Links :</strong>
          <span><a href="http://www.unipune.ac.in" target="_blank" rel="noopener noreferrer">SPPU</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.aicte-india.org" target="_blank" rel="noopener noreferrer">AICTE</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.dtemaharashtra.gov.in" target="_blank" rel="noopener noreferrer">DTE</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.ugc.ac.in" target="_blank" rel="noopener noreferrer">UGC</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="https://mahaeschol.maharashtra.gov.in/MahaEschol/Scholarships" target="_blank" rel="noopener noreferrer">Samaj Kalyan Vibhag</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://antiragging.in/site/affidavits_registration_form.aspx" target="_blank" rel="noopener noreferrer">Anti Ragging</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.nbaind.org" target="_blank" rel="noopener noreferrer">NBA</a></span>
        </p>
      </div>
    </div>
  </div>

  <!-- Slim Dark Legal Bar -->
  <div class="footer-bottom-strip">
    <div class="container footer-bottom-inner">
      <div><span>Copyright &copy; 2026 Pimpri Chinchwad College of Engineering <strong>(PCCOE)</strong></span></div>
      <div><span>Designed &amp; Developed by <a href="http://pcet.org.in/digital-marketing-team/" target="_blank" rel="noopener noreferrer" class="team-badge-link">Digital Marketing Team, PCET</a></span></div>
    </div>
  </div>
</footer>

<!-- Sticky Right-Side Quick Access Bar (#17) -->
<aside class="pccoe-quick-access-bar" aria-label="Quick Access Bar">
  <?php foreach ($SOCIAL_LINKS as $soc): ?>
    <a href="<?= pccoe_e($soc['href']) ?>" target="_blank" rel="noopener noreferrer"
       class="quick-access-link <?= pccoe_e($soc['id']) ?>" title="<?= pccoe_e($soc['label']) ?>" aria-label="<?= pccoe_e($soc['label']) ?>">
      <i class="<?= pccoe_e($soc['icon']) ?>" aria-hidden="true"></i>
    </a>
  <?php endforeach; ?>
</aside>

<!-- Back to Top Button -->
<button type="button" class="back-to-top-btn" id="backToTop" title="Back to top" aria-label="Back to top">
  <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
</button>

<!-- Shared Compact Lightbox Modal (#16 / #34) -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-labelledby="lightboxTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered lightbox-dialog">
    <div class="modal-content border-0 shadow-lg overflow-hidden">
      <div class="modal-header py-2 px-3 d-flex align-items-center justify-content-between gap-2 bg-navy-gradient border-bottom border-warning border-2">
        <h5 class="modal-title text-white fw-bold text-truncate mb-0 fs-6" id="lightboxTitle">Photo Preview</h5>
        <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-2 text-center bg-dark">
        <img id="lightboxImage" src="assets/images/common/logo/pccoe-logo.webp" alt="Gallery Preview" class="img-fluid rounded mx-auto lightbox-image-preview">
      </div>
    </div>
  </div>
</div>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=<?= pccoe_e(ASSET_VERSION) ?>"></script>
<script src="assets/js/main.js?v=<?= pccoe_e(ASSET_VERSION) ?>"></script>
<?= $extraFooterScripts ?>
</body>
</html>
