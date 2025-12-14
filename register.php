<?php
// Registration page for ECOSOUND AI
include_once 'config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include RegistrationController
include_once 'app/controllers/RegistrationController.php';
$registration = new RegistrationController($db);

// Handle registration
$registration->register();
?>