<?php
// Dashboard page for ECOSOUND AI
include_once '../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include DashboardController
include_once '../controllers/DashboardController.php';
$dashboard = new DashboardController($db);

// Show dashboard
$dashboard->showDashboard();
?>