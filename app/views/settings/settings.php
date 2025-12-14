<?php
// Settings page for ECOSOUND AI
include_once '../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include SettingsController
include_once '../../controllers/SettingsController.php';
$settings = new SettingsController($db);

// Show settings
$settings->showSettings();
?>