<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Student Satisfaction Index | PCCOE Information Technology</title>
  <meta name="description" content="Student Satisfaction Index - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.">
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
        <span>Student Corner</span>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current-page">Student Satisfaction Index</span>
      </nav>
      <h1 class="page-title">Student Satisfaction Index</h1>
      <p class="page-subtitle">Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.</p>
    </div>
  </section>

  <!-- Main Content with Sidebar -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4" aria-label="Student Corner Navigation">
        <div>
          <div data-pccoe-sidebar="student"></div>
          <div data-pccoe-video></div>
        </div>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <div class="col-lg-9 col-md-8">
<div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <h2 class="card-header text-uppercase bg-info text-white py-3 px-4 m-0 h6">Student Satisfaction Index (%)</h2>
          <div class="card-body">
            <section class="mb-4">
                <div class="table-responsive">
                <table class="table align-middle">

    <thead>
        <tr>
            <th rowspan="2">Student Satisfaction Index</th>
			<th colspan="2">AY 2024-25</th>
			<th colspan="2">AY 2023-24</th>
            <th colspan="2">AY 2022-23</th>
            <th colspan="2">AY 2021-22</th>
        </tr>
        <tr>
			<th>Sem - I</th>
            <th>Sem - II</th>
			<th>Sem - I</th>
            <th>Sem - II</th>
            <th>Sem - I</th>
            <th>Sem - II</th>
            <th>Sem - I</th>
            <th>Sem - II</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>Academics</td><td>77.5</td><td>78.5</td><td>88.33</td><td>83.22</td><td>33.64</td><td>38.12</td><td>85.79</td><td>83.21</td></tr><tr><td>Skill Development, Individual Growth and Overall Personality</td><td>79</td><td>78.83</td><td>84.5</td><td>72.55</td><td>74.15</td><td>76.97</td><td>84.12</td><td>82.18</td></tr><tr><td>Infrastructural Facilities</td><td>85.64</td><td>86.08</td><td>87.7</td><td>72.64</td><td>78.8</td><td>80.98</td><td>84.02</td><td>84.2</td></tr><tr><td>Scope and Facilities for Innovation, Research and Development</td><td>84.67</td><td>84.67</td><td>85.67</td><td>72.09</td><td>78.69</td><td>79.04</td><td>86.87</td><td>86.17</td></tr><tr><td>Placement and Higher Studies</td><td>73.78</td><td>76.67</td><td>89.11</td><td>76.48</td><td>79.62</td><td>78.59</td><td>88.54</td><td>84.23</td></tr><tr><td>Overall</td><td>81.32</td><td>81.73</td><td>81.33</td><td>75.57</td><td>79.2</td><td>80.16</td><td>85.21</td><td>85.26</td></tr>
    </tbody>
  </table>
</div>

            <div class="mt-4">
              <canvas id="myChart" aria-label="Student Satisfaction Index Bar Chart" role="img"></canvas>
            </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" crossorigin="anonymous"></script>
<script>
    // Data
    var data = {
        labels: ["Academics", "Skill Development", "Infrastructure", "Innovation & Research", "Placement & Higher Studies", "Overall"],
        datasets: [
		{
            label: 'AY 2021-22',
            backgroundColor: 'rgba(255, 99, 132, 0.5)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1,
            data: [85.79, 84.12, 84.02, 86.87, 88.54, 80.16]
        },{
            label: 'AY 2022-23',
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            data: [33.64, 74.15, 78.8, 78.69, 79.62, 79.2]
        },{
            label: 'AY 2023-24',
            backgroundColor: 'rgba(76, 187, 23, 0.5)',
            borderColor: 'rgba(76, 187, 23, 1)',
            borderWidth: 1,
            data: [88.33, 84.50, 87.70, 85.67, 89.11, 81.33]
        },{
            label: 'AY 2024-25',
            backgroundColor: 'rgba(237, 233, 157, 0.5)',
            borderColor: 'rgba(237, 233, 157, 1)',
            borderWidth: 1,
            data: [77.5, 79, 85.64, 84.67, 73.78, 81.32]
        }]
    };

    // Configuration
    var config = {
        type: 'bar',
        data: data,
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            },
            responsive: true,
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Student Satisfaction Index (%)'
            }
        }
    };

    // Create chart
    var ctx = document.getElementById('myChart').getContext('2d');
    var myChart = new Chart(ctx, config);
</script>

         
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
</body>
</html>
