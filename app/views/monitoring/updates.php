<?php
// Real-time updates endpoint for ECOSOUND AI
include_once '../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include MonitoringController
include_once '../../controllers/MonitoringController.php';
$monitoring = new MonitoringController($db);

// Get real-time updates
$monitoring->getRealTimeUpdates();
?>