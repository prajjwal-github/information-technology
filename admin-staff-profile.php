<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Admin Staff Profile | PCCOE Information Technology';
$pageDescription = 'Admin Staff Profile - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Admin Staff Profile, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Admin Staff Profile';
$breadcrumbs = ['People', 'Admin Staff Profile'];
$sidebarSection = 'people';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="People Directory Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users-gear" aria-hidden="true"></i> Admin Profile
            </h2>
            <span class="pccoe-pill-tag" id="staffCountLabel">Showing <span class="text-primary fw-bold">9</span> of 9 Staff Members</span>
          </div>
          <div class="content-card-body">

            <!-- #27 Search Box -->
            <div class="faculty-toolbar-card">
              <div class="faculty-search-box">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" id="adminStaffSearch" class="faculty-search-input" placeholder="Search admin staff by name or designation..." aria-label="Search admin staff">
              </div>
            </div>

            <!-- #10 Responsive Portal Data Table -->
            <div class="table-responsive pccoe-table-wrap">
              <table class="table table-bordered align-middle pccoe-table mb-0" id="adminStaffTable">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">Sr.No</th>
                    <th scope="col">Name</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Contact No.</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row" class="text-center">1</th>
                    <td class="fw-bold text-navy-dark">Mr. Deepak Wankhedkar (DCE)</td>
                    <td>Lab Assistant</td>
                    <td>9423495752</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">2</th>
                    <td class="fw-bold text-navy-dark">Mr. Nitin Kurwar (Msc., CSE)</td>
                    <td>Lab Assistant</td>
                    <td>7972112932</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">3</th>
                    <td class="fw-bold text-navy-dark">Mrs. Neha P. Dike (B.Sc. Comp. Sci)</td>
                    <td>Lab Assistant</td>
                    <td>9422016053</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">4</th>
                    <td class="fw-bold text-navy-dark">Mrs Shradha N Gade (BE. IT)</td>
                    <td>Lab Assistant</td>
                    <td>9765926647</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">5</th>
                    <td class="fw-bold text-navy-dark">Mr. Nikhil S. Thorve (Diploma in IT, MA)</td>
                    <td>Lab Assistant</td>
                    <td>9764796699</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">6</th>
                    <td class="fw-bold text-navy-dark">Mr. Nitin Gaikwad (Diploma in Computer)</td>
                    <td>Lab Assistant</td>
                    <td>9766123673</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">7</th>
                    <td class="fw-bold text-navy-dark">Mrs. Anjali M. Kalbhor (B. Com)</td>
                    <td>Department Clerk</td>
                    <td>8600573839</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">8</th>
                    <td class="fw-bold text-navy-dark">Mr. Nitin Kurhade</td>
                    <td>Lab Attendant</td>
                    <td>9850307682</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-center">9</th>
                    <td class="fw-bold text-navy-dark">Mr.Yogesh Fuge</td>
                    <td>Lab Attendant</td>
                    <td>7743822872</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p id="adminStaffEmpty" class="text-danger mt-4 mb-0 text-center fw-bold d-none">
              No matching staff members found.
            </p>
          </div>
        </section>

      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php
$extraFooterScripts = <<<'HTML'
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.PCCOE_UI) {
        window.PCCOE_UI.bindSearchFilter({
          inputSelector: '#adminStaffSearch',
          itemSelector: '#adminStaffTable tbody tr',
          emptySelector: '#adminStaffEmpty',
          countSelector: '#staffCountLabel',
          totalLabel: 'Staff Members'
        });
      }
    });
  </script>
HTML;

include __DIR__ . '/partials/footer.php';
?>
