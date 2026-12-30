<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Student Satisfaction Index | PCCOE Information Technology';
$pageDescription = 'Student Satisfaction Index - Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords = 'Student Satisfaction Index, PCCOE Information Technology, Department of Information Technology, PCCOE Pune';
$bannerTitle = 'Student Satisfaction Index';
$breadcrumbs = ['Student Corner', 'Student Satisfaction Index'];
$sidebarSection = 'student';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/spotlight.php';
include __DIR__ . '/partials/page-banner.php';
?>

  <!-- Main Content with Sidebar -->
  <div class="container py-4">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Student Corner Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <!-- ===== PAGE CONTENT START ===== -->
      <main class="col-lg-9 col-md-8 main-content-stream" id="main-content">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chart-column" aria-hidden="true"></i> Student Satisfaction Index (%)
            </h2>
          </div>
          <div class="content-card-body">
            <div class="table-responsive pccoe-table-wrap mb-4">
              <table class="table table-bordered align-middle pccoe-table mb-0 text-center">
                <thead>
                  <tr>
                    <th scope="col" rowspan="2">Student Satisfaction Index</th>
                    <th scope="col" colspan="2">AY 2024-25</th>
                    <th scope="col" colspan="2">AY 2023-24</th>
                    <th scope="col" colspan="2">AY 2022-23</th>
                    <th scope="col" colspan="2">AY 2021-22</th>
                  </tr>
                  <tr>
                    <th scope="col">Sem - I</th>
                    <th scope="col">Sem - II</th>
                    <th scope="col">Sem - I</th>
                    <th scope="col">Sem - II</th>
                    <th scope="col">Sem - I</th>
                    <th scope="col">Sem - II</th>
                    <th scope="col">Sem - I</th>
                    <th scope="col">Sem - II</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><th scope="row" class="text-start">Academics</th><td>77.5</td><td>78.5</td><td>88.33</td><td>83.22</td><td>33.64</td><td>38.12</td><td>85.79</td><td>83.21</td></tr>
                  <tr><th scope="row" class="text-start">Skill Development, Individual Growth and Overall Personality</th><td>79</td><td>78.83</td><td>84.5</td><td>72.55</td><td>74.15</td><td>76.97</td><td>84.12</td><td>82.18</td></tr>
                  <tr><th scope="row" class="text-start">Infrastructural Facilities</th><td>85.64</td><td>86.08</td><td>87.7</td><td>72.64</td><td>78.8</td><td>80.98</td><td>84.02</td><td>84.2</td></tr>
                  <tr><th scope="row" class="text-start">Scope and Facilities for Innovation, Research and Development</th><td>84.67</td><td>84.67</td><td>85.67</td><td>72.09</td><td>78.69</td><td>79.04</td><td>86.87</td><td>86.17</td></tr>
                  <tr><th scope="row" class="text-start">Placement and Higher Studies</th><td>73.78</td><td>76.67</td><td>89.11</td><td>76.48</td><td>79.62</td><td>78.59</td><td>88.54</td><td>84.23</td></tr>
                  <tr class="fw-bold bg-navy-wash"><th scope="row" class="text-start">Overall</th><td>81.32</td><td>81.73</td><td>81.33</td><td>75.57</td><td>79.2</td><td>80.16</td><td>85.21</td><td>85.26</td></tr>
                </tbody>
              </table>
            </div>

            <div class="mt-4">
              <canvas id="myChart" aria-label="Student Satisfaction Index Bar Chart" role="img"></canvas>
            </div>
          </div>
        </section>
      </main>
      <!-- ===== PAGE CONTENT END ===== -->

    </div>
  </div>

<?php
$extraFooterScripts = <<<'HTML'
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
HTML;
include __DIR__ . '/partials/footer.php';
?>
