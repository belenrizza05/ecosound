<?php
// Main entry point for ECOSOUND AI
include_once 'config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Check if user is logged in
session_start();

if(isset($_SESSION['user_id'])) {
    // User is logged in, redirect to dashboard
    header("Location: app/views/dashboard/index.php");
    exit();
} else {
    // User is not logged in, show landing page
    include 'app/views/landing.php';
}
?>