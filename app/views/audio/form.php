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
    <title>Upload Audio - ECOSOUND AI</title>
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
                        <a class="nav-link active" href="#"><i class="fas fa-upload me-1"></i>Upload Audio</a>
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
                            <li><a class="dropdown-item" href="../../../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Audio File</h5>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="upload_endpoint.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="audio_file" class="form-label">Select Audio File</label>
                                <input type="file" class="form-control" id="audio_file" name="audio_file" accept=".wav,.mp3" required>
                                <div class="form-text">Supported formats: WAV, MP3 (Max size: 10MB)</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" placeholder="Enter location where audio was recorded">
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-cloud-upload-alt me-1"></i>Upload and Analyze
                                </button>
                            </div>
                        </form>
                        
                        <div class="mt-4">
                            <h6><i class="fas fa-info-circle me-1"></i>How it works:</h6>
                            <ul>
                                <li>Upload a WAV or MP3 audio file recorded in a forest area</li>
                                <li>Our AI system will analyze the audio for signs of illegal logging</li>
                                <li>You'll receive instant feedback on detected sounds and confidence levels</li>
                                <li>Suspicious activities will trigger alerts for further investigation</li>
                            </ul>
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
</body>
</html>