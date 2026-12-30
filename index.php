<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'PCCOE | Information Technology';
$pageDescription = 'Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune. Course started in the year 2001.';
$pageKeywords = 'PCCOE, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$sidebarSection = 'home';
$showHomeSidebarExtras = true;

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
?>

  <!-- #04. Unified Hero Photo Showcase Slider -->
  <section class="broad-hero-section" aria-label="Department Photo Gallery and Banners">
    <div class="broad-slider-container">
      <div class="hero-slider">
        <div class="slide-item active" data-caption="IT Team">
          <img src="assets/images/undated/home/slider/it-team.webp" alt="IT Team" class="broad-slide-img" decoding="async">
        </div>
        <div class="slide-item" data-caption="B.Tech Batch 2024-25">
          <img src="assets/images/2024-25/home/slider/btech-batch-2024-25.webp" alt="B.Tech Batch 2024-25" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="Final Year B.Tech Batch 2024-25">
          <img src="assets/images/2024-25/home/slider/final-year-btech-batch-2024-25.webp" alt="Final Year B.Tech Batch 2024-25" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="Akshardhara Inauguration">
          <img src="assets/images/undated/home/slider/akshardhara-inauguration.webp" alt="Akshardhara Inauguration" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="IEEE &amp; ITSA Team">
          <img src="assets/images/undated/home/slider/ieee-itsa-team.webp" alt="IEEE &amp; ITSA Team" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="MS-Excel Workshop">
          <img src="assets/images/undated/home/slider/ms-excel-workshop.webp" alt="MS-Excel Workshop" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="SY Induction">
          <img src="assets/images/undated/home/slider/sy-induction.webp" alt="SY Induction" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="Teachers Day">
          <img src="assets/images/undated/home/slider/teachers-day.webp" alt="Teachers Day" class="broad-slide-img" loading="lazy" decoding="async">
        </div>
        <div class="slide-item" data-caption="FY - M/Tech. Induction">
          <img src="assets/images/undated/home/slider/fy-mtech-induction.webp" alt="FY - M/Tech. Induction" class="broad-slide-img" loading="lazy" decoding="async">
        </div>

        <button type="button" class="slider-arrow-btn prev" aria-label="Previous Slide">
          <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="slider-arrow-btn next" aria-label="Next Slide">
          <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>

        <div class="hero-caption-overlay">
          <span class="hero-caption-text">IT Team</span>
        </div>
      </div>
    </div>
  </section>

  <!-- #14. Key Metrics Counter Section (Existing IT Figures) -->
  <section class="container metrics-section my-4" aria-label="Department Statistics">
    <div class="row row-cols-2 row-cols-lg-4 g-3">
      <div class="col">
        <div class="metric-card accent-red h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="2001" data-start="1990">2001</div>
            <div class="metric-label">Year Established</div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="metric-card h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="300" data-suffix="+">300+</div>
            <div class="metric-label">Patents</div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="metric-card accent-gold h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-copyright" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="200" data-suffix="+">200+</div>
            <div class="metric-label">Copyrights</div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="metric-card accent-cyan h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="500" data-suffix="+">500+</div>
            <div class="metric-label">Paper Publications</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Homepage 2-Column Layout -->
  <div class="container main-layout-grid py-3">
    <div class="row g-4">

      <!-- Left Sidebar (#07 Portal + #20 Video + Notices + Helpdesk) -->
      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Quick Links and Notices">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- Main Page Content Stream -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <h1 class="visually-hidden">Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune</h1>

        <!-- 1. ABOUT US OVERVIEW BLOCK -->
        <section class="content-block-card" id="about-us">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-building-columns" aria-hidden="true"></i> Information Technology — About Us
            </h2>
            <span class="block-badge">Since 2001</span>
          </div>
          <div class="block-body">
            <p class="about-dept-intro">
              Course started in the year 2001 with a vision to develop high quality Information Technology professionals through
              Quality Education and dedicated faculty. The Information Technology Department has well established state of the art
              computer laboratories and class rooms equipped with modern teaching aids and computing facilities. It is a measure of
              its success that in a short span of time, the institution gives out a promise of attaining excellence and keeping
              abreast of latest technological developments around, for utility thereon.
            </p>
            <p class="about-dept-intro">
              Department has the competent Faculty and dedicated Staff do work hard to groom the technical and overall personality
              of students through meticulously planned, outcome based curriculum delivery with co-curricular and extra-curricular
              enjoyable learning activities.
            </p>

            <div class="mt-4 pt-3 border-top">
              <h3 class="h6 fw-bold text-navy-dark mb-3">
                <i class="fa-solid fa-file-shield text-primary me-2" aria-hidden="true"></i> Mandatory Disclosure and PCET Brochure
              </h3>
              <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col">
                  <a href="assets/pdf/mandatory-disclosure.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card h-100">
                    <div class="pdf-card-left">
                      <span class="pdf-icon"><i class="fa-solid fa-file-shield" aria-hidden="true"></i></span>
                      <div class="pdf-info">
                        <span class="pdf-title">Mandatory Disclosure</span>
                        <span class="pdf-meta">Official Document (PDF)</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                </div>
                <div class="col">
                  <a href="assets/pdf/pcet-brochure-2026.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card h-100">
                    <div class="pdf-card-left">
                      <span class="pdf-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                      <div class="pdf-info">
                        <span class="pdf-title">PCET Brochure</span>
                        <span class="pdf-meta">Official Document (PDF)</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 2. IT DEPARTMENT AT A GLANCE (#13) -->
        <section class="content-block-card" id="dept-glance">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-shapes" aria-hidden="true"></i> IT Department at Glance
            </h2>
            <span class="block-badge">Overview</span>
          </div>
          <div class="block-body">
            <div class="row row-cols-1 row-cols-md-3 g-3">
              <div class="col">
                <article class="glance-card h-100">
                  <div class="glance-media-box">
                    <img src="assets/images/common/logo/it-dept-logo.png" alt="IT DEPARTMENT" class="glance-img contain-mode" width="225" height="145" loading="lazy" decoding="async">
                    <span class="glance-badge-tag">Department</span>
                  </div>
                  <div class="glance-content">
                    <h3 class="glance-title">IT DEPARTMENT</h3>
                    <p class="glance-text">Information technology at PCCOE is committed for value added quality technical education</p>
                    <a href="about.php" class="glance-btn">Know More &rarr;</a>
                  </div>
                </article>
              </div>

              <div class="col">
                <article class="glance-card h-100">
                  <div class="glance-media-box hod-glance-box">
                    <img src="assets/images/common/home/hod-desk.jpg" alt="FROM HOD'S DESK" class="glance-img hod-portrait-mode" width="225" height="145" loading="lazy" decoding="async">
                    <span class="glance-badge-tag">HOD Desk</span>
                  </div>
                  <div class="glance-content">
                    <h3 class="glance-title">FROM HOD'S DESK</h3>
                    <p class="glance-text">The Goal of Education is advancement of knowledge. The vision of the department</p>
                    <a href="hod.php" class="glance-btn">Know More &rarr;</a>
                  </div>
                </article>
              </div>

              <div class="col">
                <article class="glance-card h-100">
                  <div class="glance-media-box glance-icon-stage d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-bullseye" aria-hidden="true"></i>
                    <span class="glance-badge-tag">Vision &amp; Mission</span>
                  </div>
                  <div class="glance-content">
                    <h3 class="glance-title">VISION AND MISSION</h3>
                    <p class="glance-text">Department Vision, Mission Statements, PEOs, POs, and Program Specific Outcomes.</p>
                    <a href="vision-mission.php" class="glance-btn">Know More &rarr;</a>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </section>

        <!-- 3. HONOUR & MINOR COURSES -->
        <section class="content-block-card" id="honours-minors">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Honour &amp; Minor Courses
            </h2>
            <span class="block-badge">Specializations</span>
          </div>
          <div class="block-body">
            <div class="row row-cols-2 row-cols-md-4 g-3">
              <div class="col">
                <div class="pillar-mini-card text-center h-100">
                  <i class="fa-solid fa-chart-pie" aria-hidden="true"></i>
                  <h3 class="h6 fw-bold text-navy mb-0">Data Science</h3>
                </div>
              </div>
              <div class="col">
                <div class="pillar-mini-card text-center h-100">
                  <i class="fa-solid fa-brain" aria-hidden="true"></i>
                  <h3 class="h6 fw-bold text-navy mb-0">AI &amp; ML</h3>
                </div>
              </div>
              <div class="col">
                <div class="pillar-mini-card text-center h-100">
                  <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                  <h3 class="h6 fw-bold text-navy mb-0">Cyber Security</h3>
                </div>
              </div>
              <div class="col">
                <div class="pillar-mini-card text-center h-100">
                  <i class="fa-solid fa-link" aria-hidden="true"></i>
                  <h3 class="h6 fw-bold text-navy mb-0">blockchain</h3>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 4. STUDENT TESTIMONIALS (#15) -->
        <section class="content-block-card" id="testimonials">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-comments" aria-hidden="true"></i> Student Testimonials
            </h2>
            <span class="block-badge">50+ Book Publications &amp; Alumni Voices</span>
          </div>
          <div class="block-body testimonials-wrapper">
            <div class="testimonial-track-container">
              <div class="testimonial-track">

                <!-- Slide Page 1 -->
                <div class="testimonial-slide-page">
                  <article class="testimonial-modern-card h-100">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/shivam-desale.jpg" alt="Shivam Desale" class="testi-avatar-img" loading="lazy" decoding="async">
                    </div>
                    <h3 class="testi-name">Shivam Desale</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"PCCOE is one of the Best college in Maharashtra . Not only famous for the Placements, But multiple opportunities regarding Internships, Higher studies ,Research are provided . Perfect balance between academics and extra curricular is followed here."</p>
                  </article>

                  <article class="testimonial-modern-card h-100">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/sharvari-deshmukh.jpg" alt="Sharvari Deshmukh" class="testi-avatar-img" loading="lazy" decoding="async">
                    </div>
                    <h3 class="testi-name">Sharvari Deshmukh</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"I am proud to be a part of this college. The dedication and hard work of teachers put so far has allowed me to succeed in many ways as well as improving my skills. I would suggest to enjoy the journey as PCCOEian and you will fly with beautiful colors."</p>
                  </article>

                  <article class="testimonial-modern-card h-100">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/pooja-katpale.jpg" alt="Pooja Katpale" class="testi-avatar-img" loading="lazy" decoding="async">
                    </div>
                    <h3 class="testi-name">Pooja Katpale</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"It gives me immense pleasure to say that I could be a part of the PCCOE family. The college gives us ample opportunities to project our skills, technical as well as artistic. It has an excellent teaching faculty, well-equipped labs, classrooms, etc. The campus is very beautiful and also provides really good placement opportunities combined with many internship programs and seminars by experts. It's been a great experience so far. I would prefer for upcoming students to join up here and make their future bright."</p>
                  </article>
                </div>

                <!-- Slide Page 2 -->
                <div class="testimonial-slide-page">
                  <article class="testimonial-modern-card h-100">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/pratik-barathe.jpg" alt="Pratik Barathe" class="testi-avatar-img" loading="lazy" decoding="async">
                    </div>
                    <h3 class="testi-name">Pratik Barathe</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"Pune is home to numerous exceptional engineering colleges, with Pimpri Chinchwad College of Engineering (PCCOE), Nigdi, standing out as a top choice. Renowned for experienced faculty and premier campus placements across India, PCCOE, Nigdi, particularly excels in fostering a vibrant research culture, with a strong emphasis on its Information Technology Department. This commitment is evidenced by impressive numbers such as 300+ patents, 200+ copyrights, 500+ paper publications, and 50+ book publications. Consequently, PCCOE, Nigdi, is widely recognized as one of Pune's premier engineering institutions, with a notable distinction in information technology excellence."</p>
                  </article>

                  <article class="testimonial-modern-card h-100">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/vaibhav-srivastav.jpg" alt="Vaibhav Srivastav" class="testi-avatar-img" loading="lazy" decoding="async">
                    </div>
                    <h3 class="testi-name">Vaibhav Srivastav</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"The best college in the country. Thanks to PCCOE college, teachers and staff for all the guidance and support in my educational journey . Blessed to be a part of this wonderful college."</p>
                  </article>

                  <article class="testimonial-modern-card h-100">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/viraj-dhamdhere.jpg" alt="Viraj Dhamdhere" class="testi-avatar-img" loading="lazy" decoding="async">
                    </div>
                    <h3 class="testi-name">Viraj Dhamdhere</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"I joined PCCOE in 2008, like most of the people at that time it was not my first choice also it was not known Brand, I still remeber first day where infrastructure, Asthetics and everything was to the minimal. But progress is synonym for PCCOE. I have seen its growth and it's at the cost of lot of dedication, Hard work and some very right desicions. Discipline was always an important part of PCCOE and at some time it felt like a School of Engineering. But this accounted as a big reason for its success. All required facilities like Computer Labs, Libraries, Study Rooms, Mess, Hostels are well equipped and sufficient but distinguished factor is efforts provided by college to get their students employed. I remember doing preplacement classes and realized its importance when I saw stundents from other colleges. There are many extracurricular activities like NSS, Sports, Cultural events, Elections in right proportion to keep you entertained still having great focus on exams. If you wish to pursue cultural career while doing your graduation then its not the right place for you. Finance is a huge factor to get graduated and PCCOE excceeds expectation there as it was one of the most reasonable college at that time. As i said at the start , PCCOE was not the first choice for me, but at the end of 4 years i realised, it was the best choice i made. Having said that, I truly believe that PCCOE deserves a great credit of what I am today Professionally."</p>
                  </article>
                </div>

              </div>
            </div>

            <div class="testi-controls">
              <button type="button" class="testi-nav-btn prev" aria-label="Previous Testimonials"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
              <button type="button" class="testi-bullet active" aria-label="Page 1"></button>
              <button type="button" class="testi-bullet" aria-label="Page 2"></button>
              <button type="button" class="testi-nav-btn next" aria-label="Next Testimonials"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </div>
          </div>
        </section>

        <!-- 5. SWARATARANG 2K24 & IMPORTANT LINKS -->
        <section class="content-block-card" id="video-section">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Events &amp; Important Links
            </h2>
            <span class="block-badge">Campus Culture</span>
          </div>
          <div class="block-body">
            <div class="row g-4">
              <div class="col-md-6">
                <h3 class="h6 fw-bold text-navy-dark mb-3"><i class="fa-solid fa-music text-primary me-2" aria-hidden="true"></i> Swaratarang 2k24</h3>
                <button type="button" class="event-poster-btn" data-lightbox-src="assets/images/2024/home/events/swaratarang-2k24.webp" data-lightbox-caption="Swaratarang 2k24" aria-label="Open Swaratarang 2k24 poster">
                  <img src="assets/images/2024/home/events/swaratarang-2k24.webp" alt="Swaratarang 2k24" class="img-fluid" loading="lazy" decoding="async">
                  <span class="event-poster-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                </button>
              </div>

              <div class="col-md-6">
                <h3 class="h6 fw-bold text-navy-dark mb-3"><i class="fa-solid fa-link text-primary me-2" aria-hidden="true"></i> Important Links</h3>
                <div class="d-grid gap-3">
                  <a href="http://www.unipune.ac.in/" target="_blank" rel="noopener noreferrer" class="pdf-card">
                    <div class="pdf-card-left">
                      <span class="pdf-icon pdf-icon-navy"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></span>
                      <div class="pdf-info"><span class="pdf-title">Savitribai Phule Pune University</span></div>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                  <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" class="pdf-card">
                    <div class="pdf-card-left">
                      <span class="pdf-icon pdf-icon-navy"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
                      <div class="pdf-info"><span class="pdf-title">Pimpri Chinchwad College Of Engineering</span></div>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                  <a href="https://www.aicte-india.org/" target="_blank" rel="noopener noreferrer" class="pdf-card">
                    <div class="pdf-card-left">
                      <span class="pdf-icon pdf-icon-navy"><i class="fa-solid fa-landmark" aria-hidden="true"></i></span>
                      <div class="pdf-info"><span class="pdf-title">All India Council for Technical Education</span></div>
                    </div>
                    <span class="pdf-download-btn" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- Welcome FDP Poster Modal -->
  <div class="modal fade" id="welcomePopup" tabindex="-1" aria-label="fdp 2026" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content position-relative bg-transparent border-0">
        <button type="button" class="btn-close bg-white p-2 rounded-circle position-absolute top-0 end-0 m-2 z-2" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="assets/images/2026/home/events/fdp-poster-nextgen.webp" alt="fdp 2026" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
