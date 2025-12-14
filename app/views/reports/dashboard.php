<?php
// Check if user is logged in
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - ECOSOUND AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../../../public/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <img src="../../../public/images/denr-logo.png" alt="DENR Logo" class="me-2" style="height: 30px;">
                ECOSOUND AI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../../dashboard/index.php"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../audio/form.php"><i class="fas fa-upload me-1"></i>Upload Audio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../alerts/alerts.php"><i class="fas fa-bell me-1"></i>Alerts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-chart-bar me-1"></i>Reports</a>
                    </li>
                    <?php if($_SESSION['user_role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../settings/index.php"><i class="fas fa-cog me-1"></i>Settings</a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../../../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <!-- Header -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2><i class="fas fa-chart-bar me-2"></i>Reports & Analytics</h2>
                    <div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-download me-1"></i>Export Report
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="generate_csv.php"><i class="fas fa-file-csv me-2"></i>Export as CSV</a></li>
                                <li><a class="dropdown-item" href="generate_pdf.php"><i class="fas fa-file-pdf me-2"></i>Export as PDF</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <p class="text-muted">Comprehensive analytics and reporting on environmental sound detections</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Total Detections</h5>
                                <h2><?php echo $detectionStats['total'] ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-headphones"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Confirmed Threats</h5>
                                <h2><?php echo $detectionStats['confirmed'] ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Pending Review</h5>
                                <h2><?php echo $detectionStats['pending'] ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Avg. Confidence</h5>
                                <h2><?php echo $detectionStats['avg_confidence'] ?? 0; ?>%</h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Detection Trends (Last 30 Days)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="trendChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Sound Type Distribution</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="distributionChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Report Table -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-table me-2"></i>Detailed Detection Report</h5>
                        <div>
                            <select class="form-select form-select-sm" style="width: auto; display: inline-block;">
                                <option>Last 7 Days</option>
                                <option selected>Last 30 Days</option>
                                <option>Last 90 Days</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Total Detections</th>
                                        <th>Confirmed</th>
                                        <th>Pending</th>
                                        <th>Avg. Confidence</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($reportData) && !empty($reportData)): ?>
                                        <?php foreach($reportData as $data): ?>
                                        <tr>
                                            <td><?php echo date('M j, Y', strtotime($data['date'])); ?></td>
                                            <td><?php echo $data['total_detections']; ?></td>
                                            <td><?php echo $data['confirmed']; ?></td>
                                            <td><?php echo $data['pending']; ?></td>
                                            <td><?php echo round($data['avg_confidence'], 2); ?>%</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-light py-3 mt-5">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">
                    <img src="../../../public/images/denr-logo.png" alt="DENR Logo" class="me-2" style="height: 20px;">
                    &copy; 2025 ECOSOUND AI. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
                datasets: [{
                    label: 'Total Detections',
                    data: [12, 19, 3, 5, 2, 3, 9],
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1,
                    fill: false
                }, {
                    label: 'Confirmed Threats',
                    data: [2, 3, 1, 0, 0, 1, 2],
                    borderColor: 'rgb(255, 99, 132)',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Distribution Chart
        const distCtx = document.getElementById('distributionChart').getContext('2d');
        const distributionChart = new Chart(distCtx, {
            type: 'pie',
            data: {
                labels: ['Chainsaw', 'Vehicle', 'Explosion', 'Normal'],
                datasets: [{
                    data: [12, 8, 3, 25],
                    backgroundColor: [
                        '#dc3545',
                        '#ffc107',
                        '#fd7e14',
                        '#28a745'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
</body>
</html>