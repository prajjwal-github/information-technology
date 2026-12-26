<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Admin Staff Profile | PCCOE Information Technology</title>
  <meta name="description" content="Admin Staff Profile - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.">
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
        <span>People</span>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current-page">Admin Staff Profile</span>
      </nav>
      <h1 class="page-title">Admin Staff Profile</h1>
      <p class="page-subtitle">Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.</p>
    </div>
  </section>

  <!-- Main Content with Sidebar -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4" aria-label="People Directory Navigation">
        <div>
          <div data-pccoe-sidebar="people"></div>
          <div data-pccoe-video></div>
        </div>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <div class="col-lg-9 col-md-8">

        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <h2 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 d-flex align-items-center justify-content-between h6">
            <span><i class="fa-solid fa-users-gear me-2" aria-hidden="true"></i><b>Admin Profile</b></span>
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold" id="staffCountLabel">Showing <span class="text-dark">9</span> of 9 Staff Members</span>
          </h2>
          <div class="card-body p-4">

            <div class="input-group mb-4 shadow-sm" role="search">
              <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              </span>
              <input type="search" id="adminStaffSearch" class="form-control border-start-0 ps-0" placeholder="Search admin staff by name or designation..." aria-label="Search admin staff">
            </div>

            <div class="dab-table-wrap">
              <table class="dab-table" id="adminStaffTable">
                <thead>
                  <tr>
                    <th scope="col">Sr.No</th>
                    <th scope="col">Name</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Contact No.</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td><p class="fw-bold mb-0">Mr. Deepak Wankhedkar (DCE)</p></td>
                    <td>Lab Assistant</td>
                    <td>9423495752</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td><p class="fw-bold mb-0">Mr. Nitin Kurwar (Msc., CSE)</p></td>
                    <td>Lab Assistant</td>
                    <td>7972112932</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td><p class="fw-bold mb-0">Mrs. Neha P. Dike (B.Sc. Comp. Sci)</p></td>
                    <td>Lab Assistant</td>
                    <td>9422016053</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td><p class="fw-bold mb-0">Mrs Shradha N Gade (BE. IT)</p></td>
                    <td>Lab Assistant</td>
                    <td>9765926647</td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td><p class="fw-bold mb-0">Mr. Nikhil S. Thorve (Diploma in IT, MA)</p></td>
                    <td>Lab Assistant</td>
                    <td>9764796699</td>
                  </tr>
                  <tr>
                    <td>6</td>
                    <td><p class="fw-bold mb-0">Mr. Nitin Gaikwad (Diploma in Computer)</p></td>
                    <td>Lab Assistant</td>
                    <td>9766123673</td>
                  </tr>
                  <tr>
                    <td>7</td>
                    <td><p class="fw-bold mb-0">Mrs. Anjali M. Kalbhor (B. Com)</p></td>
                    <td>Department Clerk</td>
                    <td>8600573839</td>
                  </tr>
                  <tr>
                    <td>8</td>
                    <td><p class="fw-bold mb-0">Mr. Nitin Kurhade</p></td>
                    <td>Lab Attendant</td>
                    <td>9850307682</td>
                  </tr>
                  <tr>
                    <td>9</td>
                    <td><p class="fw-bold mb-0">Mr.Yogesh Fuge</p></td>
                    <td>Lab Attendant</td>
                    <td>7743822872</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p id="adminStaffEmpty" class="text-danger mt-4 mb-0 text-center fw-bold" style="display: none;">
              No matching staff members found.
            </p>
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
</body>
</html>
