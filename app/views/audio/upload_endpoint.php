<?php
// Audio upload endpoint for ECOSOUND AI
include_once '../../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Include AudioController
include_once '../../../controllers/AudioController.php';
$audio = new AudioController($db);

// Handle upload and classification
$audio->uploadAndClassify();
?>