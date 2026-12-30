<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'DevOps Center of Excellence | PCCOE Information Technology';
$pageDescription = 'DevOps Center of Excellence - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'DevOps Center of Excellence, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'DevOps Center of Excellence';
$breadcrumbs = ['Research', 'DevOps Center of Excellence'];
$sidebarSection = 'research';
$activePage = 'center-of-excellence.php';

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
              <i class="fa-solid fa-gears" aria-hidden="true"></i> DEVOPS CENTER OF EXCELLENCE (DCOE)
            </h2>
          </div>
          <div class="content-card-body">
            <p class="lh-loose text-secondary mb-0">
              Department of Information Technology, Pimpri chinchwad College of Engineering has initiated
              to build Centre of Excellence (COE) in DevOps (today’s methodology in Automation
              Technologies) with an objective of developing industry institute partnership in the field of
              Automation in Software Development as well as to bridge technology gaps between industry and
              academia to foster research and knowledge among the students at PCCOE.
              DevOps is transforming how IT teams approach software. DevOps Center of Excellence (CoE)
              can help your organization maximize the potential of DevOps. The importance of CoE is to
              significantly enhance the ability of an organization to meet or exceed the goals that the center
              supports. An institute can reach its full potential when it focuses successfully on specific projects
              goals. The existence and effective functioning of the center of excellence is an essential
              instrument obtain specific results in wide variety of areas.
              As is known to all the stakeholders, there is a gap between industry and academia. The Centre of
              Excellence strives to fill this gap by conducting industry and job oriented courses and by
              providing training to place the students as per their preferred interests and industry choices.
            </p>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-circle-info" aria-hidden="true"></i> ABOUT DCOE
            </h2>
          </div>
          <div class="content-card-body">
            <div class="row g-4 align-items-center">
              <div class="col-md-4">
                <figure class="aiml-gallery-card mb-0" data-lightbox-src="assets/images/2023/dcoe/dcoe-inauguration.jpg" data-lightbox-caption="DevOps Center of Excellence" tabindex="0" role="button" aria-label="View DevOps Center of Excellence">
                  <div class="aiml-gallery-thumb">
                    <img alt="DevOps Center of Excellence" loading="lazy" decoding="async" src="assets/images/2023/dcoe/dcoe-inauguration.jpg">
                    <span class="aiml-gallery-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                  </div>
                </figure>
              </div>
              <div class="col-md-8">
                <p class="lh-loose text-secondary mb-0">
                  The Inauguration of Center of Excellence DevOps was held on 25 th February 2023. The center
                  of excellence is inaugurated by Resource Person Mr. Jayant Hinge, (Senior DevOps Engineer ,
                  Spectris PLC, Pune), Dr. Sonali Patil (Head of Department , IT), Dr. Jayashree Katti (Assosicate
                  Professor , IT), Mrs. Radha Deoghare (Assistant Professor, IT).
                  This centre will act as a place to educate DevOps Automation tools for CI/CD like Jenkins,
                  GitHub, GitHub Action, AWS, Docker, Kubernetes ,Terraform , Ansible , Chef, Puppet,
                  Sonarqube , Maven etc I to students with focus on Training, Knowledge transfer for current IT
                  needs. These center will improve employability with latest skill sets and provide opportunities
                  for developing software base d on advance technology like a CI/CD.
                </p>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-list-check" aria-hidden="true"></i> MORE ABOUT DCOE
            </h2>
          </div>
          <div class="content-card-body">
            <div class="accordion pccoe-accordion" id="dcoeAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header" id="dcoeHeadingOne">
                  <button aria-controls="dcoeCollapseOne" aria-expanded="true" class="accordion-button" data-bs-target="#dcoeCollapseOne" data-bs-toggle="collapse" type="button">
                    Objectives
                  </button>
                </h3>
                <div aria-labelledby="dcoeHeadingOne" class="accordion-collapse collapse show" data-bs-parent="#dcoeAccordion" id="dcoeCollapseOne">
                  <div class="accordion-body">
                    <ol class="lh-relaxed text-secondary mb-0">
                      <li>To study basics of DevOps</li>
                      <li>To know the various tools uses in DevOps</li>
                      <li>Helps to run project using DevOps practices.</li>
                      <li>To develop engineering professionals equipped with next generation technologies.</li>
                      <li>To provide platform to students to interact with industry experts.</li>
                    </ol>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="dcoeHeadingTwo">
                  <button aria-controls="dcoeCollapseTwo" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#dcoeCollapseTwo" data-bs-toggle="collapse" type="button">
                    Outcomes
                  </button>
                </h3>
                <div aria-labelledby="dcoeHeadingTwo" class="accordion-collapse collapse" data-bs-parent="#dcoeAccordion" id="dcoeCollapseTwo">
                  <div class="accordion-body">
                    <ol class="lh-relaxed text-secondary mb-0">
                      <li>Students understand the high-level purpose, terminology and architecture of DevOps pipelines</li>
                      <li>Students can use code repositories</li>
                      <li>Students can use technologies for automating the management of infrastructure</li>
                      <li>Students can use container technology</li>
                      <li>Students can understand orchestration technologies for automating DevOps pipelines</li>
                    </ol>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header" id="dcoeHeadingThree">
                  <button aria-controls="dcoeCollapseThree" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#dcoeCollapseThree" data-bs-toggle="collapse" type="button">
                    Functions of Center of Excellence
                  </button>
                </h3>
                <div aria-labelledby="dcoeHeadingThree" class="accordion-collapse collapse" data-bs-parent="#dcoeAccordion" id="dcoeCollapseThree">
                  <div class="accordion-body">
                    <ol class="lh-relaxed text-secondary mb-0">
                      <li>To conduct high Quality Training with special focus on emerging technologies in DevOps like Jenkins , JUnit, Docker, Kubernetes.</li>
                      <li>To develop association between academia and industry for the benefit of the skill development sector.</li>
                      <li>To upgrade the Centre’s technical capacity</li>
                      <li>Focuses on enabling software practitioners to combine the management of software development with infrastructure/operations practices.</li>
                      <li>DevOps integrates development and operations practices through the use of tools, practices, and automation of those practices in order to streamline the development and delivery of software.</li>
                      <li>DevOps includes a wide variety of practices encompassing coding, testing, conﬁguration management, integration, packaging, deployment, and monitoring.</li>
                      <li>This CoE proposes a solution to utilizing DevOps technology in the classroom by providing a supporting system</li>
                    </ol>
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
