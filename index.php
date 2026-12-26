<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>PCCOE | Information Technology</title>
  <meta name="description" content="Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune. Course started in the year 2001.">
  <meta name="theme-color" content="#035a91">
  <link rel="icon" type="image/png" href="assets/images/common/logo/favicon-32x32.png">

  <!-- Fonts and icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

  <!-- Bootstrap 5 (stored in assets/vendor) -->
  <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">

  <!-- Shared Design System & Component Styles -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-index">

  <!-- Shared Site Header & Navigation -->
  <div data-pccoe-header></div>

  <!-- Broad Showcase Slider (Full Width) -->
  <section class="broad-hero-section" aria-label="Department Photo Gallery and Banners">
    <div class="broad-slider-container">
      <div class="hero-slider">
        <div class="slide-item active" data-caption="IT Team">
          <img src="assets/images/undated/home/slider/it-team.webp" alt="IT Team" class="broad-slide-img">
        </div>
        <div class="slide-item" data-caption="B.Tech Batch 2024-25">
          <img src="assets/images/2024-25/home/slider/btech-batch-2024-25.webp" alt="B.Tech Batch 2024-25" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="Final Year B.Tech Batch 2024-25">
          <img src="assets/images/2024-25/home/slider/final-year-btech-batch-2024-25.webp" alt="Final Year B.Tech Batch 2024-25" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="Akshardhara Inauguration">
          <img src="assets/images/undated/home/slider/akshardhara-inauguration.webp" alt="Akshardhara Inauguration" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="IEEE &amp; ITSA Team">
          <img src="assets/images/undated/home/slider/ieee-itsa-team.webp" alt="IEEE &amp; ITSA Team" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="MS-Excel Workshop">
          <img src="assets/images/undated/home/slider/ms-excel-workshop.webp" alt="MS-Excel Workshop" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="SY Induction">
          <img src="assets/images/undated/home/slider/sy-induction.webp" alt="SY Induction" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="Teachers Day">
          <img src="assets/images/undated/home/slider/teachers-day.webp" alt="Teachers Day" class="broad-slide-img" loading="lazy">
        </div>
        <div class="slide-item" data-caption="FY - M/Tech. Induction">
          <img src="assets/images/undated/home/slider/fy-mtech-induction.webp" alt="FY - M/Tech. Induction" class="broad-slide-img" loading="lazy">
        </div>
      </div>

      <button type="button" class="slider-arrow-btn prev" aria-label="Previous Slide"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
      <button type="button" class="slider-arrow-btn next" aria-label="Next Slide"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>

      <div class="broad-slider-dots">
        <button type="button" class="indicator-dot active" aria-label="IT Team"></button>
        <button type="button" class="indicator-dot" aria-label="B.Tech Batch 2024-25"></button>
        <button type="button" class="indicator-dot" aria-label="Final Year B.Tech Batch 2024-25"></button>
        <button type="button" class="indicator-dot" aria-label="Akshardhara Inauguration"></button>
        <button type="button" class="indicator-dot" aria-label="IEEE &amp; ITSA Team"></button>
        <button type="button" class="indicator-dot" aria-label="MS-Excel Workshop"></button>
        <button type="button" class="indicator-dot" aria-label="SY Induction"></button>
        <button type="button" class="indicator-dot" aria-label="Teachers Day"></button>
        <button type="button" class="indicator-dot" aria-label="FY - M/Tech. Induction"></button>
      </div>
    </div>
  </section>

  <!-- Key Metrics Counter Section (Existing IT Figures) -->
  <section class="container metrics-section my-4" aria-label="Department Statistics">
    <div class="row g-3 metrics-grid">
      <div class="col-6 col-lg-3">
        <div class="metric-card accent-red h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="2001" data-start="1990">2001</div>
            <div class="metric-label">Year Established</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="metric-card h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="300" data-suffix="+">300+</div>
            <div class="metric-label">Patents</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="metric-card accent-gold h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-copyright" aria-hidden="true"></i></div>
          <div>
            <div class="metric-number" data-target="200" data-suffix="+">200+</div>
            <div class="metric-label">Copyrights</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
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

      <!-- Left Sidebar -->
      <aside class="col-lg-3 col-md-4 sidebar-wrapper" role="complementary" aria-label="Department Quick Links and Notices">

        <!-- Department Portal Card -->
        <div class="sidebar-card">
          <div class="sidebar-header">
            <i class="fa-solid fa-compass" aria-hidden="true"></i> Department Portal
          </div>
          <ul class="sidebar-nav-list">
            <li class="sidebar-nav-item active"><a href="index.php">Home <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="about.php">About Department <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="hod.php">HOD Desk <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="faculty-profile.php">Faculty Profile <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="b-tech-it.php">B.Tech Information Technology <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="m-tech-it.php">M.Tech(AI &amp; DS) IT Engineering <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="btechsyllabus.php">Syllabus <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="research-area-sigs.php">Research Areas - SIGs <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="placements.php">Placements <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="student-dev-welfare.php">Student Development &amp; Welfare <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
            <li class="sidebar-nav-item"><a href="contact.php">Contact us <i class="fa-solid fa-angle-right" aria-hidden="true"></i></a></li>
          </ul>
        </div>

        <!-- Video Tour Card -->
        <div class="sidebar-card">
          <div class="sidebar-header accent">
            <i class="fa-solid fa-video" aria-hidden="true"></i> Video Section
          </div>
          <div class="video-card-body">
            <div class="video-player-container">
              <iframe src="https://www.youtube.com/embed/vz3CXNBfAaY" title="IT Department Virtual Tour" loading="lazy"
                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
            <h4 class="video-meta-title">IT Department Virtual Tour</h4>
            <p class="video-meta-subtitle mb-2">Explore Department of Information Technology classrooms, laboratories, and campus spaces.</p>
            <a href="https://youtu.be/vz3CXNBfAaY" target="_blank" rel="noopener noreferrer" class="small fw-bold"><i class="fa-brands fa-youtube text-danger me-1" aria-hidden="true"></i> Watch on YouTube</a>
          </div>
        </div>

        <!-- Notices / News & Announcements -->
        <div class="sidebar-card">
          <div class="sidebar-header justify-content-between">
            <span><i class="fa-solid fa-bell" aria-hidden="true"></i> NOTICES</span>
            <a href="notices.php" class="small fw-bold" style="color: #fde047;">Notices &rarr;</a>
          </div>
          <div class="px-3 py-2 bg-light border-bottom small fw-bold text-uppercase" style="color: var(--pccoe-navy);">
            NEWS &amp; ANNOUNCEMENTS
          </div>
          <div class="notice-feed notice-scroll" tabindex="0" aria-label="News and announcements">
            <div class="notice-item">
              <a href="https://forms.gle/RMai1bpV2W3gYsWe9" target="_blank" rel="noopener noreferrer" class="notice-link">
                <strong>One-Week International FDP on Next-Generation AI and Industry 5.0</strong> scheduled from 3rd August to 10th August 2026.
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/images/undated/home/fsd-workshop-iic.png" target="_blank" rel="noopener noreferrer" class="notice-link">
                Full STack Developer Readiness
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/images/2026/home/events/innoveda-2026-poster.webp" target="_blank" rel="noopener noreferrer" class="notice-link">
                INNOVEDA 2026- Young Researcher's Conference
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/pdf/one-week-online-fdp-on-security-privacy-and-robustness-in-aiml-and-deep-learning-systems.pdf" target="_blank" rel="noopener noreferrer" class="notice-link">
                "One-Week Online FDP on “Security, Privacy, and Robustness in AI/ML and Deep Learning Systems"
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/pdf/fdp-pccoe-2025-26.pdf" target="_blank" rel="noopener noreferrer" class="notice-link">
                One Week International Faculty Development Programon  Mastering AI with Federated Deep Learning for Edge-Centric Applications
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/pdf/fdp-on-ree-with-ai.pdf" target="_blank" rel="noopener noreferrer" class="notice-link">
                Upcoming National Level Online FDP on-Revolutionizing Engineering Education using Artificial Intelligence: ML, DL and Generative AI, scheduled from 24/03/2025 to 28/03/2025.
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/images/undated/home/ishan-toraskar.jpeg" target="_blank" rel="noopener noreferrer" class="notice-link">
                Heartiest Congratulation to Ishan Toraskar for achieving International Excellence Award in Writing/Poetry organized by The Artist Talks
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/images/2024/home/disha-ieee-award.jpeg" target="_blank" rel="noopener noreferrer" class="notice-link">
                Heartiest congratulations to Disha Kamalaskar on winning the 2024 Outstanding Student Volunteer Award from the IEEE Pune Section
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/images/2024/home/ishan-top-100-writers.jpeg" target="_blank" rel="noopener noreferrer" class="notice-link">
                Congratulations to Ishan Toraskar to secure a position among the Top 100 National Writers in India at the Best Pensith Awards 2024
              </a>
            </div>
            <div class="notice-item">
              <a href="assets/images/undated/home/mulsetu.jpg" target="_blank" rel="noopener noreferrer" class="notice-link">
                Congratulations to team "Mulsetu Agrotech Pvt. Ltd." startup on winning 1st prize of IIC Cell Event Startup Event and has been shortlisted for the Pune IIC Cell Event
              </a>
            </div>
            <div class="notice-item">
              <div class="small" style="line-height: 1.45; color: var(--text-main);">
                <strong>IT Department Student 2nd time received PCCoE Best Outgoing Student of 2023-24</strong><br>
                Winner is Suraj Jha<br>
                -Twice ICPC regionalist'22,23<br>
                -Placed in Barclays<br>
                IT has won this award earlier also -<br>
                🏆2022 Nupur Kulkarni<br>
                🥈2023 Esha Mohod (Runner Up)<br>
                🏆2024 Suraj Jha<br>
                Congratulations to all the shining stars.
              </div>
            </div>
            <div class="notice-item">
              <div class="small" style="line-height: 1.45; color: var(--text-main);">
                <strong>An Engaging Learning Experience!</strong><br>
                Renowned ACM India Consultant <a href="https://india.acm.org/education/learning/esp/abhijat-vichare" target="_blank" rel="noopener noreferrer" class="fw-semibold">Dr. Abhijat Vichare</a> Imparts Invaluable Insights on Operating Systems to Third-Year Students by conducting an intriguing lecture.
              </div>
            </div>
            <div class="notice-item">
              <div class="small" style="line-height: 1.45; color: var(--text-main);">
                <strong>PCET's infinity 90.4 FM New Podcast Series</strong><br>
                <a href="https://youtu.be/Cu03eST5p4Y" target="_blank" rel="noopener noreferrer" class="fw-semibold">"ते सध्या काय करतात"</a> by Mr. Viraj Dhamdhere (2011 batch Alumni)
              </div>
            </div>
            <div class="notice-item">
              <div class="small" style="line-height: 1.45; color: var(--text-main);">
                Proud to receive 5 awards at the IEEE AGM for students (Rakshi and Laxman), faculty members:<br>
                -Dr. Anuja Jadhav Pathak -Student Branch Counselor of the Year Award and<br>
                -Dr. Ashvini Tonge Ladekar - Professional Member of the Year Award<br>
                Special appreciation to PCCoE for good initiatives like Blockchain Group.
              </div>
            </div>
          </div>
        </div>

        <!-- Department Helpdesk -->
        <div class="sidebar-card" style="background: linear-gradient(135deg, var(--pccoe-navy-wash) 0%, #ffffff 100%);">
          <div class="sidebar-header" style="background: var(--pccoe-navy); border-bottom: 2px solid var(--pccoe-gold-primary);">
            <i class="fa-solid fa-headset" aria-hidden="true"></i> Department Helpdesk
          </div>
          <div style="padding: 16px; font-size: 0.825rem;">
            <p style="color: var(--pccoe-navy); font-weight: 700; margin-bottom: 6px;"><i class="fa-solid fa-phone" style="color: var(--pccoe-gold-dark);" aria-hidden="true"></i> 020-27600061-2222</p>
            <p style="color: var(--text-secondary); margin-bottom: 12px;"><i class="fa-solid fa-envelope" style="color: var(--pccoe-gold-dark);" aria-hidden="true"></i> Pccoeitdept@gmail.com</p>
            <a href="contact.php" class="glance-btn" style="width: 100%;">Contact us &rarr;</a>
          </div>
        </div>

      </aside>

      <!-- Main Page Content Stream -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content" role="main">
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
              <h3 class="info-pane-title mb-3">
                <i class="fa-solid fa-file-shield" aria-hidden="true"></i> Mandatory Disclosure and PCET Brochure
              </h3>
              <div class="pdf-download-grid">
                <a href="assets/pdf/mandatory-disclosure.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-shield" aria-hidden="true"></i></div>
                    <div class="pdf-info">
                      <span class="pdf-title">Mandatory Disclosure</span>
                      <span class="pdf-meta">Official Document (PDF)</span>
                    </div>
                  </div>
                  <span class="pdf-download-btn"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                </a>
                <a href="assets/pdf/pcet-brochure-2026.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
                    <div class="pdf-info">
                      <span class="pdf-title">PCET Brochure</span>
                      <span class="pdf-meta">Official Document (PDF)</span>
                    </div>
                  </div>
                  <span class="pdf-download-btn"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                </a>
              </div>
            </div>
          </div>
        </section>

        <!-- 2. IT DEPARTMENT AT A GLANCE -->
        <section class="content-block-card" id="dept-glance">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-shapes" aria-hidden="true"></i> IT Department at Glance
            </h2>
            <span class="block-badge">Overview</span>
          </div>
          <div class="block-body">
            <div class="glance-grid">
              <div class="glance-card">
                <div class="glance-media-box">
                  <img src="assets/images/common/logo/it-dept-logo.png" alt="IT DEPARTMENT" class="glance-img contain-mode" loading="lazy">
                  <span class="glance-badge-tag">Department</span>
                </div>
                <div class="glance-content">
                  <h3 class="glance-title">IT DEPARTMENT</h3>
                  <p class="glance-text">Information technology at PCCOE is committed for value added quality technical education</p>
                  <a href="about.php" class="glance-btn">Know More &rarr;</a>
                </div>
              </div>

              <div class="glance-card">
                <div class="glance-media-box">
                  <img src="assets/images/common/home/hod-desk.jpg" alt="FROM HOD'S DESK" class="glance-img" loading="lazy">
                  <span class="glance-badge-tag">HOD Desk</span>
                </div>
                <div class="glance-content">
                  <h3 class="glance-title">FROM HOD'S DESK</h3>
                  <p class="glance-text">The Goal of Education is advancement of knowledge. The vision of the department</p>
                  <a href="hod.php" class="glance-btn">Know More &rarr;</a>
                </div>
              </div>

              <div class="glance-card">
                <div class="glance-media-box d-flex align-items-center justify-content-center" style="background: var(--pccoe-navy-wash);">
                  <i class="fa-solid fa-bullseye" style="font-size: 3.5rem; color: var(--pccoe-navy);" aria-hidden="true"></i>
                  <span class="glance-badge-tag">Vision &amp; Mission</span>
                </div>
                <div class="glance-content">
                  <h3 class="glance-title">VISION AND MISSION</h3>
                  <p class="glance-text">Department Vision, Mission Statements, PEOs, POs, and Program Specific Outcomes.</p>
                  <a href="vision-mission.php" class="glance-btn">Know More &rarr;</a>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 3. HONOUR & MINOR COURSES + SWARATARANG & IMPORTANT LINKS -->
        <section class="content-block-card" id="honours-minors">
          <div class="block-header">
            <h2 class="block-header-title m-0">
              <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Honour &amp; Minor Courses
            </h2>
            <span class="block-badge">Specializations</span>
          </div>
          <div class="block-body">
            <div class="honours-mini-grid">
              <div class="pillar-mini-card text-center">
                <i class="fa-solid fa-chart-pie" aria-hidden="true"></i>
                <h3 class="h6 fw-bold mb-0" style="color: var(--pccoe-navy);">Data Science</h3>
              </div>
              <div class="pillar-mini-card text-center">
                <i class="fa-solid fa-brain" aria-hidden="true"></i>
                <h3 class="h6 fw-bold mb-0" style="color: var(--pccoe-navy);">AI &amp; ML</h3>
              </div>
              <div class="pillar-mini-card text-center">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <h3 class="h6 fw-bold mb-0" style="color: var(--pccoe-navy);">Cyber Security</h3>
              </div>
              <div class="pillar-mini-card text-center">
                <i class="fa-solid fa-link" aria-hidden="true"></i>
                <h3 class="h6 fw-bold mb-0" style="color: var(--pccoe-navy);">blockchain</h3>
              </div>
            </div>
          </div>
        </section>

        <!-- 4. STUDENT TESTIMONIALS -->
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
                  <div class="testimonial-modern-card">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/shivam-desale.jpg" alt="Shivam Desale" class="testi-avatar-img" loading="lazy">
                    </div>
                    <h3 class="testi-name">Shivam Desale</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"PCCOE is one of the Best college in Maharashtra . Not only famous for the Placements, But multiple opportunities regarding Internships, Higher studies ,Research are provided . Perfect balance between academics and extra curricular is followed here."</p>
                  </div>

                  <div class="testimonial-modern-card">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/sharvari-deshmukh.jpg" alt="Sharvari Deshmukh" class="testi-avatar-img" loading="lazy">
                    </div>
                    <h3 class="testi-name">Sharvari Deshmukh</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"I am proud to be a part of this college. The dedication and hard work of teachers put so far has allowed me to succeed in many ways as well as improving my skills. I would suggest to enjoy the journey as PCCOEian and you will fly with beautiful colors."</p>
                  </div>

                  <div class="testimonial-modern-card">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/pooja-katpale.jpg" alt="Pooja Katpale" class="testi-avatar-img" loading="lazy">
                    </div>
                    <h3 class="testi-name">Pooja Katpale</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"It gives me immense pleasure to say that I could be a part of the PCCOE family. The college gives us ample opportunities to project our skills, technical as well as artistic. It has an excellent teaching faculty, well-equipped labs, classrooms, etc. The campus is very beautiful and also provides really good placement opportunities combined with many internship programs and seminars by experts. It's been a great experience so far. I would prefer for upcoming students to join up here and make their future bright."</p>
                  </div>
                </div>

                <!-- Slide Page 2 -->
                <div class="testimonial-slide-page">
                  <div class="testimonial-modern-card">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/pratik-barathe.jpg" alt="Pratik Barathe" class="testi-avatar-img" loading="lazy">
                    </div>
                    <h3 class="testi-name">Pratik Barathe</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"Pune is home to numerous exceptional engineering colleges, with Pimpri Chinchwad College of Engineering (PCCOE), Nigdi, standing out as a top choice. Renowned for experienced faculty and premier campus placements across India, PCCOE, Nigdi, particularly excels in fostering a vibrant research culture, with a strong emphasis on its Information Technology Department. This commitment is evidenced by impressive numbers such as 300+ patents, 200+ copyrights, 500+ paper publications, and 50+ book publications. Consequently, PCCOE, Nigdi, is widely recognized as one of Pune's premier engineering institutions, with a notable distinction in information technology excellence."</p>
                  </div>

                  <div class="testimonial-modern-card">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/vaibhav-srivastav.jpg" alt="Vaibhav Srivastav" class="testi-avatar-img" loading="lazy">
                    </div>
                    <h3 class="testi-name">Vaibhav Srivastav</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"The best college in the country. Thanks to PCCOE college, teachers and staff for all the guidance and support in my educational journey . Blessed to be a part of this wonderful college."</p>
                  </div>

                  <div class="testimonial-modern-card">
                    <div class="testi-avatar-frame">
                      <img src="assets/images/common/home/testimonials/viraj-dhamdhere.jpg" alt="Viraj Dhamdhere" class="testi-avatar-img" loading="lazy">
                    </div>
                    <h3 class="testi-name">Viraj Dhamdhere</h3>
                    <div class="testi-role">Student Testimonial</div>
                    <p class="testi-quote">"I joined PCCOE in 2008, like most of the people at that time it was not my first choice also it was not known Brand, I still remeber first day where infrastructure, Asthetics and everything was to the minimal. But progress is synonym for PCCOE. I have seen its growth and it's at the cost of lot of dedication, Hard work and some very right desicions. Discipline was always an important part of PCCOE and at some time it felt like a School of Engineering. But this accounted as a big reason for its success. All required facilities like Computer Labs, Libraries, Study Rooms, Mess, Hostels are well equipped and sufficient but distinguished factor is efforts provided by college to get their students employed. I remember doing preplacement classes and realized its importance when I saw stundents from other colleges. There are many extracurricular activities like NSS, Sports, Cultural events, Elections in right proportion to keep you entertained still having great focus on exams. If you wish to pursue cultural career while doing your graduation then its not the right place for you. Finance is a huge factor to get graduated and PCCOE excceeds expectation there as it was one of the most reasonable college at that time. As i said at the start , PCCOE was not the first choice for me, but at the end of 4 years i realised, it was the best choice i made. Having said that, I truly believe that PCCOE deserves a great credit of what I am today Professionally."</p>
                  </div>
                </div>

              </div>
            </div>

            <div class="testi-controls">
              <button type="button" class="testi-nav-btn prev" aria-label="Previous Testimonials"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
              <div class="testi-bullet active" aria-label="Page 1"></div>
              <div class="testi-bullet" aria-label="Page 2"></div>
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
            <div class="overview-details-grid">
              <div class="info-pane">
                <h3 class="info-pane-title"><i class="fa-solid fa-music" aria-hidden="true"></i> Swaratarang 2k24</h3>
                <button type="button" class="event-poster-btn" data-bs-toggle="modal" data-bs-target="#eventBannerModal" aria-label="Open Swaratarang 2k24 poster">
                  <img src="assets/images/2024/home/events/swaratarang-2k24.webp" alt="Swaratarang 2k24">
                  <span class="event-poster-zoom"><i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i></span>
                </button>
              </div>

              <div class="info-pane">
                <h3 class="info-pane-title"><i class="fa-solid fa-link" aria-hidden="true"></i> Important Links</h3>
                <div class="d-grid gap-3">
                  <a href="http://www.unipune.ac.in/" target="_blank" rel="noopener noreferrer" class="pdf-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon" style="background: var(--pccoe-navy-subtle); color: var(--pccoe-navy);"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></div>
                      <div class="pdf-info"><span class="pdf-title">Savitribai Phule Pune University</span></div>
                    </div>
                    <span class="pdf-download-btn"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                  </a>
                  <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" class="pdf-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon" style="background: var(--pccoe-navy-subtle); color: var(--pccoe-navy);"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></div>
                      <div class="pdf-info"><span class="pdf-title">Pimpri Chinchwad College Of Engineering</span></div>
                    </div>
                    <span class="pdf-download-btn"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                  </a>
                  <a href="https://www.aicte-india.org/" target="_blank" rel="noopener noreferrer" class="pdf-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon" style="background: var(--pccoe-navy-subtle); color: var(--pccoe-navy);"><i class="fa-solid fa-landmark" aria-hidden="true"></i></div>
                      <div class="pdf-info"><span class="pdf-title">All India Council for Technical Education</span></div>
                    </div>
                    <span class="pdf-download-btn"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- Full-size Event Poster Modal -->
  <div class="modal fade" id="eventBannerModal" tabindex="-1" aria-label="Swaratarang 2k24" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content position-relative bg-transparent border-0">
        <button type="button" class="btn-close bg-white p-2 rounded-circle position-absolute top-0 end-0 m-2" style="z-index: 2;" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="assets/images/2024/home/events/swaratarang-2k24.webp" alt="Swaratarang 2k24" class="img-fluid rounded shadow" loading="lazy">
      </div>
    </div>
  </div>

  <!-- Welcome FDP Poster Modal -->
  <div class="modal fade" id="welcomePopup" tabindex="-1" aria-label="fdp 2026" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content position-relative bg-transparent border-0">
        <button type="button" class="btn-close bg-white p-2 rounded-circle position-absolute top-0 end-0 m-2" style="z-index: 2;" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="assets/images/2026/home/events/fdp-poster-nextgen.webp" alt="fdp 2026" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>

  <!-- Shared Master Footer & Back to Top -->
  <div data-pccoe-footer></div>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/site-components.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
