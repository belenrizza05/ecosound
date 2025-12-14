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
    <title>Alerts - ECOSOUND AI</title>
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
                        <a class="nav-link active" href="#"><i class="fas fa-bell me-1"></i>Alerts</a>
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
                            <li><a class="dropdown-item" href="../../../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-bell me-2"></i>Alerts Dashboard</h2>
                    <button class="btn btn-success" id="refreshAlerts">
                        <i class="fas fa-sync-alt me-1"></i>Refresh Alerts
                    </button>
                </div>
            </div>
        </div>

        <!-- Alert Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-danger text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>High Priority</h5>
                                <h2><?php echo $high_priority_alerts ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-exclamation-circle"></i>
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
                                <h5>Medium Priority</h5>
                                <h2><?php echo $medium_priority_alerts ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-exclamation-triangle"></i>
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
                                <h5>Low Priority</h5>
                                <h2><?php echo $low_priority_alerts ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-info-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-secondary text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Resolved</h5>
                                <h2><?php echo $resolved_alerts ?? 0; ?></h2>
                            </div>
                            <div class="fs-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Alerts Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Active Alerts</h5>
                        <div>
                            <select class="form-select form-select-sm d-inline-block w-auto me-2" id="priorityFilter">
                                <option value="">All Priorities</option>
                                <option value="high">High Priority</option>
                                <option value="medium">Medium Priority</option>
                                <option value="low">Low Priority</option>
                            </select>
                            <select class="form-select form-select-sm d-inline-block w-auto" id="statusFilter">
                                <option value="">All Statuses</option>
                                <option value="new">New</option>
                                <option value="acknowledged">Acknowledged</option>
                                <option value="in_progress">In Progress</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="alertsTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Sound Type</th>
                                        <th>Confidence</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Detected At</th>
                                        <th>Location</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($detections) && !empty($detections)): ?>
                                        <?php foreach($detections as $detection): ?>
                                        <tr data-priority="<?php echo $detection['confidence'] > 90 ? 'high' : ($detection['confidence'] > 70 ? 'medium' : 'low'); ?>">
                                            <td><?php echo $detection['id']; ?></td>
                                            <td><?php echo ucfirst($detection['sound_type']); ?></td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar <?php echo $detection['confidence'] > 80 ? 'bg-danger' : ($detection['confidence'] > 50 ? 'bg-warning' : 'bg-info'); ?>" 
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
                                                <?php if($detection['confidence'] > 90): ?>
                                                    <span class="badge bg-danger">High</span>
                                                <?php elseif($detection['confidence'] > 70): ?>
                                                    <span class="badge bg-warning">Medium</span>
                                                <?php else: ?>
                                                    <span class="badge bg-info">Low</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm status-update" data-id="<?php echo $detection['id']; ?>">
                                                    <option value="new" <?php echo ($detection['status'] == 'new') ? 'selected' : ''; ?>>New</option>
                                                    <option value="acknowledged" <?php echo ($detection['status'] == 'acknowledged') ? 'selected' : ''; ?>>Acknowledged</option>
                                                    <option value="in_progress" <?php echo ($detection['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
                                                    <option value="resolved" <?php echo ($detection['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
                                                </select>
                                            </td>
                                            <td><?php echo date('M j, Y H:i:s', strtotime($detection['detected_at'])); ?></td>
                                            <td><?php echo $detection['location'] ?? 'Unknown'; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary view-details" data-id="<?php echo $detection['id']; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success acknowledge-alert" data-id="<?php echo $detection['id']; ?>">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No active alerts found</td>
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

    <!-- Alert Details Modal -->
    <div class="modal fade" id="alertDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-bell me-2"></i>Alert Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="alertDetailsContent">
                        <!-- Alert details will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="resolveAlertBtn">Mark as Resolved</button>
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
        // Filter alerts by priority
        document.getElementById('priorityFilter').addEventListener('change', function() {
            const priority = this.value;
            const rows = document.querySelectorAll('#alertsTable tbody tr');
            
            rows.forEach(row => {
                if (priority === '') {
                    row.style.display = '';
                } else {
                    const rowPriority = row.getAttribute('data-priority');
                    row.style.display = rowPriority === priority ? '' : 'none';
                }
            });
        });

        // Filter alerts by status
        document.getElementById('statusFilter').addEventListener('change', function() {
            // In a real implementation, this would filter by status
            // For now, we'll just show an alert
            if (this.value !== '') {
                alert('In a full implementation, alerts would be filtered by status: ' + this.value);
            }
        });

        // Refresh alerts button
        document.getElementById('refreshAlerts').addEventListener('click', function() {
            // In a real implementation, this would refresh the alerts
            alert('In a full implementation, alerts would be refreshed in real-time');
        });

        // View alert details
        document.querySelectorAll('.view-details').forEach(button => {
            button.addEventListener('click', function() {
                const alertId = this.getAttribute('data-id');
                // In a real implementation, this would load alert details
                document.getElementById('alertDetailsContent').innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Alert Information</h6>
                            <p><strong>ID:</strong> ${alertId}</p>
                            <p><strong>Type:</strong> Chainsaw Detection</p>
                            <p><strong>Confidence:</strong> 92%</p>
                            <p><strong>Priority:</strong> <span class="badge bg-danger">High</span></p>
                            <p><strong>Status:</strong> New</p>
                            <p><strong>Detected:</strong> Dec 14, 2025 10:30:45</p>
                            <p><strong>Location:</strong> Sector 7, GPS Coordinates: 14.5995° N, 120.9842° E</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Audio Sample</h6>
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-file-audio fa-3x mb-2"></i>
                                <p>chainsaw_detection_12345.wav</p>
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
                var modal = new bootstrap.Modal(document.getElementById('alertDetailsModal'));
                modal.show();
            });
        });

        // Acknowledge alert
        document.querySelectorAll('.acknowledge-alert').forEach(button => {
            button.addEventListener('click', function() {
                const alertId = this.getAttribute('data-id');
                // In a real implementation, this would update the alert status
                alert('Alert #' + alertId + ' acknowledged');
                // Update the status dropdown for this alert
                const statusSelect = this.closest('tr').querySelector('.status-update');
                statusSelect.value = 'acknowledged';
            });
        });

        // Resolve alert
        document.getElementById('resolveAlertBtn').addEventListener('click', function() {
            alert('Alert marked as resolved');
            var modal = bootstrap.Modal.getInstance(document.getElementById('alertDetailsModal'));
            modal.hide();
        });
    </script>
</body>
</html>