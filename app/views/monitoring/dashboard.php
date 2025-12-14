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
    <title>Real-Time Monitoring - ECOSOUND AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../../public/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-tree me-2"></i>ECOSOUND AI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../dashboard.php"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../audio/upload.php"><i class="fas fa-upload me-1"></i>Upload Audio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-bell me-1"></i>Monitoring</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-chart-bar me-1"></i>Reports</a>
                    </li>
                    <?php if($_SESSION['user_role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../settings/settings.php"><i class="fas fa-cog me-1"></i>Settings</a>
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
        <!-- Header -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2><i class="fas fa-bell me-2"></i>Real-Time Monitoring</h2>
                    <div>
                        <span class="badge bg-success">Live</span>
                        <button class="btn btn-sm btn-outline-primary ms-2" id="refreshBtn">
                            <i class="fas fa-sync-alt me-1"></i>Refresh
                        </button>
                    </div>
                </div>
                <p class="text-muted">Live feed of environmental sound detections across all monitored sectors</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Total Detections</h5>
                                <h2><?php echo $total_detections ?? 0; ?></h2>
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
                                <h2><?php echo $pending_detections ?? 0; ?></h2>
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
                                <h2><?php echo $confirmed_detections ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Feed and Map -->
        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-stream me-2"></i>Live Detection Feed</h5>
                        <div>
                            <select class="form-select form-select-sm" id="filterStatus">
                                <option value="all">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="false_positive">False Positive</option>
                            </select>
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
                                <tbody>
                                    <?php if(isset($detections) && !empty($detections)): ?>
                                        <?php foreach($detections as $detection): ?>
                                        <tr data-status="<?php echo $detection['status']; ?>">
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
                                                <button class="btn btn-sm btn-outline-primary">Review</button>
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
                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Forest Map</h5>
                    </div>
                    <div class="card-body">
                        <div class="bg-light border rounded" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt fa-3x text-success mb-3"></i>
                                <p class="mb-0">Interactive Forest Map</p>
                                <small class="text-muted">Detections shown by location</small>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h6>Legend</h6>
                            <div class="d-flex flex-wrap">
                                <div class="me-3 mb-2">
                                    <span class="badge bg-danger me-1">&#9632;</span>
                                    <span>Confirmed Threat</span>
                                </div>
                                <div class="me-3 mb-2">
                                    <span class="badge bg-warning me-1">&#9632;</span>
                                    <span>Pending Review</span>
                                </div>
                                <div class="me-3 mb-2">
                                    <span class="badge bg-success me-1">&#9632;</span>
                                    <span>Normal Activity</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Alerts -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i>Recent High-Confidence Alerts</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            <div>
                                <h5 class="mb-1">High Confidence Chainsaw Detection</h5>
                                <p class="mb-0">92% confidence in Sector 7 at 14:25:33. Immediate investigation recommended.</p>
                                <small class="text-muted">2 minutes ago</small>
                            </div>
                            <div class="ms-auto">
                                <button class="btn btn-sm btn-danger">Acknowledge</button>
                            </div>
                        </div>
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                            <div>
                                <h5 class="mb-1">Vehicle Sound Detected</h5>
                                <p class="mb-0">78% confidence in Sector 3 at 13:42:17. Possible unauthorized access.</p>
                                <small class="text-muted">15 minutes ago</small>
                            </div>
                            <div class="ms-auto">
                                <button class="btn btn-sm btn-warning">Acknowledge</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-light py-3 mt-5">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 ECOSOUND AI. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Function to refresh data
        function refreshData() {
            // In a real implementation, this would fetch new data from the server
            console.log('Refreshing data...');
            
            // Show loading indicator
            const refreshBtn = document.getElementById('refreshBtn');
            const originalText = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Refreshing...';
            refreshBtn.disabled = true;
            
            // Simulate API call delay
            setTimeout(() => {
                // Reset button
                refreshBtn.innerHTML = originalText;
                refreshBtn.disabled = false;
                
                // Show notification
                alert('Data refreshed successfully!');
            }, 1000);
        }
        
        // Add event listener to refresh button
        document.getElementById('refreshBtn').addEventListener('click', refreshData);
        
        // Filter functionality
        document.getElementById('filterStatus').addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('#detectionsTable tbody tr');
            
            rows.forEach(row => {
                if (filterValue === 'all') {
                    row.style.display = '';
                } else {
                    const rowStatus = row.getAttribute('data-status');
                    row.style.display = rowStatus === filterValue ? '' : 'none';
                }
            });
        });
        
        // Simulate real-time updates (in a real app, this would use WebSockets)
        setInterval(() => {
            // This would fetch new data and update the UI
            console.log('Checking for updates...');
        }, 30000); // Check every 30 seconds
    </script>
</body>
</html>