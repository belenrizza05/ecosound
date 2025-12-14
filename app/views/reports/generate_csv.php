<?php
// Generate CSV report for ECOSOUND AI
include_once '../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include ReportsController
include_once '../../controllers/ReportsController.php';
$reports = new ReportsController($db);

// Generate CSV report
$reports->generateCSVReport();
?>