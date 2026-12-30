<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Research Areas - SIGs | PCCOE Information Technology';
$pageDescription = 'Research Areas - SIGs - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Research Areas - SIGs, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Research Areas - SIGs';
$breadcrumbs = ['Research', 'Research Areas - SIGs'];
$sidebarSection = 'research';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Research Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-microscope" aria-hidden="true"></i> Research And Innovation Coordinator
            </h2>
          </div>
          <div class="content-card-body">
            <!-- #18 Coordinator Split Profile Layout -->
            <div class="hod-profile-layout mb-0">
              <article class="coordinator-profile-card hod-portrait-card text-center">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/common/research-area-sigs/faculty-maya-bembde.jpg" alt="Research Areas - SIGs" loading="lazy" decoding="async">
                </div>
                <h3 class="faculty-card-name">Dr. Maya S. Bembde</h3>
                <div class="faculty-card-desig">R &amp; D Coordinator</div>
                <div class="small text-muted mb-2">(Information Technology Department)</div>
                <div class="coordinator-contact-box">
                  <div class="coordinator-contact-row">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <div><span class="fw-semibold text-navy-dark">Contact: 8888541015</span></div>
                  </div>
                  <div class="coordinator-contact-row">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <div><a href="mailto:maya.bembde@pccoepune.org" class="text-decoration-none fw-semibold text-navy-dark">Email: maya.bembde@pccoepune.org</a></div>
                  </div>
                </div>
              </article>
              <div class="profile-message">
                <p class="lh-loose text-secondary mb-0">
                  Being a R &amp; D (Research &amp; Development) coordinator of the Information Technology Department, I'd like to take this chance to expose you to the Department's R&amp;D; culture.
R &amp; D is essential to any educational institution. Research and development produces novel concepts and applications that are useful to society.  All facets of society are now occupied by several disciplines, such as networks, information security, artificial intelligence, machine learning, blockchain, computer vision, Augmented Reality etc. We teachers take on a responsibility to mold our students' potential through various channels since we think they have enormous innovative potential. Through various R&amp;D; cell-led initiatives, we always place a priority on encouraging students to develop their research skills and innovative thinking. Special interest groups (SIGs) have been developed to cooperate research among academics and students with similar research interests in order to promote the culture of continuous learning. To provide teachers and students with the most recent technological capabilities, these SIGs sponsor various workshops and training sessions.
                </p>
              </div>
            </div>
          </div>
        </section>

        <div class="alert alert-info mb-4 small d-flex align-items-center gap-2 text-uppercase fw-bold" role="note">
          <i class="fa-solid fa-circle-info fs-5" aria-hidden="true"></i>
          <div>It department provides two special interest groups. Each Comprises of Following subdomains:</div>
        </div>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-brain" aria-hidden="true"></i> Artificial Intelligence and Machine Learning (AI &amp; ML)
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Livestock Health</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Augmented Reality</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Virtual Reality</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Disease Prediction</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Fake news detection</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Driver Monitoring System</div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Computer Network and Security(CNS)
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Cryptography</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Intrusion Detection</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Cyber Security</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Secret Sharing</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Blockchain Technology</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Network Security</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Privacy Preservation</div>
                </div>
              </div>
              <div class="col">
                <div class="facility-chip-card h-100">
                  <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                  <div class="fw-bold text-navy-dark">Virtual Cryptography</div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users" aria-hidden="true"></i> Team Members
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="card h-100 border shadow-sm">
                  <div class="card-header bg-light fw-bold text-navy-dark text-uppercase small">Artificial Intelligence and Machine Learning (AI &amp; ML)</div>
                  <div class="card-body d-flex flex-column gap-2">
                    <a class="facility-chip-card" href="https://roshaniraut531.wixsite.com/roshaniraut" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr Roshani Raut (Convener)</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/dr-rajesh-phursule" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr Rajesh Phursule (Secretary)</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/jaya-dewan" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr. Jaya H. Dewan</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/pccoepune.org/sandhya-waghere/" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Sandhya Waghere</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/tanuja-patankar" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Tanuja Patankar</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/babita-jane" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Babita Jane</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/ashviniladekar" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Ashwini Ladekar</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/drgulbaksheejdharmale" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr. Gulbakshi Dharmale</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/sapanakolambe/home" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Sapana A. Kolambe</span>
                    </a>
                    <a class="facility-chip-card" href="https://sphurtideshmukh.wordpress.com/about/" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Sphurti Deshmukh</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/rakhispagar/bio" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Rakhi Pagar</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/pccoepune.org/mrs-madhuri-kethari/home?authuser=0" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Mrs. Madhuri Kethari</span>
                    </a>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card h-100 border shadow-sm">
                  <div class="card-header bg-light fw-bold text-navy-dark text-uppercase small">Computer Network and Security (CNS)</div>
                  <div class="card-body d-flex flex-column gap-2">
                    <a class="facility-chip-card" href="https://sites.google.com/view/dr-maya-s-bembde/home" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr Maya S. Bembde (Convener)</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/pccoepune.org/radhadeoghare/home" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Prof. Radha Deoghare (Secretary)</span>
                    </a>
                    <a class="facility-chip-card" href="https://sonalidpatil.com" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr. Sonali Patil</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/dr-jayashree-katti/?pli=1" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr. Jayashree Katti</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/pccoepune.org/ramkrishna-vadali" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Dr. Ramkrishna S. Vadali</span>
                    </a>
                    <a class="facility-chip-card" href="https://sites.google.com/view/mrsrohinipise" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Prof. Rohini Pise</span>
                    </a>
                    <a class="facility-chip-card" href="https://shradhatawde.netlify.app/" target="_blank" rel="noopener noreferrer">
                      <div class="facility-chip-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                      <span class="fw-bold text-navy-dark">Prof. Shraddha Tawade</span>
                    </a>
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
