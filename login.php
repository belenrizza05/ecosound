<?php
// Login page for ECOSOUND AI
include_once 'config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include AuthController
include_once 'app/controllers/AuthController.php';
$auth = new AuthController($db);

// Handle login
$auth->login();
?>