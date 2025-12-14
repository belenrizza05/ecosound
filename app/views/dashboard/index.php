<?php
// Check if user is logged in
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ECOSOUND AI</title>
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
                        <a class="nav-link active" href="#"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../audio/form.php"><i class="fas fa-upload me-1"></i>Upload Audio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../alerts/alerts.php"><i class="fas fa-bell me-1"></i>Alerts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../reports/index.php"><i class="fas fa-chart-bar me-1"></i>Reports</a>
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
                            <li><a class="dropdown-item" href="../../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <!-- Welcome Banner -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-tree fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0">Welcome back, <?php echo $_SESSION['user_name']; ?>!</h4>
                        <p class="mb-0">You're helping protect our forests with ECOSOUND AI.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mt-4" id="statsCards">
            <div class="col-md-4">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Total Detections</h5>
                                <h2 id="totalDetections"><?php echo $total_detections ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-headphones"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Pending Review</h5>
                                <h2 id="pendingDetections"><?php echo $pending_detections ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Confirmed Threats</h5>
                                <h2 id="confirmedDetections"><?php echo $confirmed_detections ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Detections and Charts -->
        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Recent Detections</h5>
                        <div>
                            <button class="btn btn-sm btn-outline-success me-2" id="refreshData">
                                <i class="fas fa-sync-alt me-1"></i>Refresh Data
                            </button>
                            <a href="../alerts/alerts.php" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-bell me-1"></i>View All Alerts
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="detectionsTable">
                                <thead>
                                    <tr>
                                        <th>Sound Type</th>
                                        <th>Confidence</th>
                                        <th>Status</th>
                                        <th>Detected At</th>
                                        <th>Location</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="detectionsBody">
                                    <?php if(isset($detections) && !empty($detections)): ?>
                                        <?php foreach($detections as $detection): ?>
                                        <tr>
                                            <td><?php echo ucfirst($detection['sound_type']); ?></td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar <?php echo $detection['confidence'] > 80 ? 'bg-success' : ($detection['confidence'] > 50 ? 'bg-warning' : 'bg-danger'); ?>" 
                                                         role="progressbar" 
                                                         style="width: <?php echo $detection['confidence']; ?>%" 
                                                         aria-valuenow="<?php echo $detection['confidence']; ?>" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        <?php echo $detection['confidence']; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($detection['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php elseif($detection['status'] == 'confirmed'): ?>
                                                    <span class="badge bg-danger">Confirmed</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">False Positive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('M j, Y H:i:s', strtotime($detection['detected_at'])); ?></td>
                                            <td><?php echo $detection['location'] ?? 'Unknown'; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary review-btn" data-id="<?php echo $detection['id']; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No detections found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Detection Distribution</h5>
                        <button class="btn btn-sm btn-outline-primary" id="refreshChart">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <canvas id="detectionChart"></canvas>
                    </div>
                </div>
                
                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="../audio/form.php" class="btn btn-success">
                                <i class="fas fa-upload me-1"></i>Upload Audio
                            </a>
                            <a href="../alerts/alerts.php" class="btn btn-outline-danger">
                                <i class="fas fa-bell me-1"></i>View Alerts
                            </a>
                            <a href="../reports/index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-download me-1"></i>Export Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Timeline -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h5>
                        <button class="btn btn-sm btn-outline-primary" id="refreshTimeline">
                            <i class="fas fa-sync-alt me-1"></i>Refresh
                        </button>
                    </div>
                    <div class="card-body">
                        <ul class="timeline" id="activityTimeline">
                            <li>
                                <div class="timeline-badge bg-success"><i class="fas fa-bell"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h6 class="timeline-title">New Detection</h6>
                                        <p class="text-muted"><small>2 hours ago</small></p>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Chainsaw sound detected with 92% confidence in Sector 7</p>
                                    </div>
                                </div>
                            </li>
                            <li class="timeline-inverted">
                                <div class="timeline-badge bg-warning"><i class="fas fa-clock"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h6 class="timeline-title">Pending Review</h6>
                                        <p class="text-muted"><small>4 hours ago</small></p>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Vehicle sound detected with 78% confidence in Sector 3</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="timeline-badge bg-info"><i class="fas fa-check"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h6 class="timeline-title">Detection Confirmed</h6>
                                        <p class="text-muted"><small>1 day ago</small></p>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Explosion sound confirmed in Sector 5, authorities notified</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detection Review Modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-search me-2"></i>Detection Review</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="detectionDetails">
                        <!-- Detection details will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" id="markPending">Mark as Pending</button>
                    <button type="button" class="btn btn-danger" id="markConfirmed">Confirm Threat</button>
                    <button type="button" class="btn btn-success" id="markFalsePositive">False Positive</button>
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
        // Initialize chart
        const ctx = document.getElementById('detectionChart').getContext('2d');
        const detectionChart = new Chart(ctx, {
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

        // Auto-refresh data every 30 seconds
        setInterval(function() {
            refreshDashboardData();
        }, 30000);

        // Refresh data button
        document.getElementById('refreshData').addEventListener('click', function() {
            refreshDashboardData();
        });

        // Refresh chart button
        document.getElementById('refreshChart').addEventListener('click', function() {
            // In a real implementation, this would refresh the chart data
            alert('Chart data refreshed');
        });

        // Refresh timeline button
        document.getElementById('refreshTimeline').addEventListener('click', function() {
            // In a real implementation, this would refresh the timeline
            alert('Activity timeline refreshed');
        });

        // Review button
        document.querySelectorAll('.review-btn').forEach(button => {
            button.addEventListener('click', function() {
                const detectionId = this.getAttribute('data-id');
                // Load detection details
                document.getElementById('detectionDetails').innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Detection Information</h6>
                            <p><strong>ID:</strong> ${detectionId}</p>
                            <p><strong>Type:</strong> Chainsaw</p>
                            <p><strong>Confidence:</strong> 92%</p>
                            <p><strong>Status:</strong> <span class="badge bg-warning">Pending</span></p>
                            <p><strong>Detected:</strong> Dec 14, 2025 10:30:45</p>
                            <p><strong>Location:</strong> Sector 7, GPS: 14.5995° N, 120.9842° E</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Audio Sample</h6>
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-file-audio fa-3x mb-2"></i>
                                <p>chainsaw_detection_${detectionId}.wav</p>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-play me-1"></i>Play Audio
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <h6>Analysis Details</h6>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 92%">Chainsaw (92%)</div>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 5%">Vehicle (5%)</div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 3%">Normal (3%)</div>
                        </div>
                    </div>
                `;
                var modal = new bootstrap.Modal(document.getElementById('reviewModal'));
                modal.show();
            });
        });

        // Mark as pending
        document.getElementById('markPending').addEventListener('click', function() {
            alert('Detection marked as pending for review');
            var modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
            modal.hide();
        });

        // Confirm threat
        document.getElementById('markConfirmed').addEventListener('click', function() {
            alert('Threat confirmed and authorities notified');
            var modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
            modal.hide();
        });

        // Mark as false positive
        document.getElementById('markFalsePositive').addEventListener('click', function() {
            alert('Detection marked as false positive');
            var modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
            modal.hide();
        });

        // Function to refresh dashboard data
        function refreshDashboardData() {
            // In a real implementation, this would fetch new data from the server
            // For now, we'll just show an alert
            console.log('Refreshing dashboard data...');
            
            // Simulate updating stats (in a real app, this would come from AJAX)
            /*
            fetch('../monitoring/updates.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('totalDetections').textContent = data.total_detections;
                        document.getElementById('pendingDetections').textContent = data.pending_detections;
                        document.getElementById('confirmedDetections').textContent = data.confirmed_detections;
                        
                        // Update detections table
                        const tbody = document.getElementById('detectionsBody');
                        tbody.innerHTML = '';
                        data.detections.forEach(detection => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${detection.sound_type.charAt(0).toUpperCase() + detection.sound_type.slice(1)}</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar ${detection.confidence > 80 ? 'bg-success' : (detection.confidence > 50 ? 'bg-warning' : 'bg-danger')}" 
                                             role="progressbar" 
                                             style="width: ${detection.confidence}%" 
                                             aria-valuenow="${detection.confidence}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            ${detection.confidence}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    ${detection.status == 'pending' ? '<span class="badge bg-warning">Pending</span>' : 
                                      detection.status == 'confirmed' ? '<span class="badge bg-danger">Confirmed</span>' : 
                                      '<span class="badge bg-secondary">False Positive</span>'}
                                </td>
                                <td>${new Date(detection.detected_at).toLocaleString()}</td>
                                <td>${detection.location || 'Unknown'}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary review-btn" data-id="${detection.id}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            `;
                            tbody.appendChild(row);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error refreshing data:', error);
                });
            */
        }
    </script>
</body>
</html>