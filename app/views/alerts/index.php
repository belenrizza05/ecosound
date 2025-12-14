<?php
// Alerts dashboard for ECOSOUND AI
include_once '../../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include MonitoringController
include_once '../../controllers/MonitoringController.php';
$alerts = new MonitoringController($db);

// Show alerts dashboard
$alerts->showMonitoringDashboard();
?>