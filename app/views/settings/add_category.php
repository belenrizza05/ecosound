<?php
// Add category endpoint for ECOSOUND AI
include_once '../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include SettingsController
include_once '../../controllers/SettingsController.php';
$settings = new SettingsController($db);

// Add category
$settings->addCategory();
?>