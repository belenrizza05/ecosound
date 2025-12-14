<?php
// Audio controller for ECOSOUND AI
session_start();

class AudioController {
    private $detection;
    private $aiService;
    
    public function __construct($db) {
        // Check if user is logged in
        if(!isset($_SESSION['user_id'])) {
            header("Location: ../../login.php");
            exit();
        }
        
        include_once dirname(__FILE__) . '/../models/Detection.php';
        include_once dirname(__FILE__) . '/../services/AIService.php';
        
        $this->detection = new Detection($db);
        $this->aiService = new AIService();
    }
    
    // Show audio upload form
    public function showUploadForm() {
        include '../views/audio/form.php';
    }
    
    // Handle audio upload and classification
    public function uploadAndClassify() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['audio_file'])) {
            // Validate file upload
            if ($_FILES['audio_file']['error'] !== UPLOAD_ERR_OK) {
                $error = "File upload error. Please try again.";
                include '../views/audio/form.php';
                return;
            }
            
            // Validate file type
            $allowedTypes = ['audio/wav', 'audio/mp3', 'audio/mpeg', 'audio/x-wav'];
            if (!in_array($_FILES['audio_file']['type'], $allowedTypes)) {
                $error = "Invalid file type. Please upload WAV or MP3 files only.";
                include '../views/audio/form.php';
                return;
            }
            
            // Validate file size (max 10MB)
            if ($_FILES['audio_file']['size'] > 10 * 1024 * 1024) {
                $error = "File too large. Maximum file size is 10MB.";
                include '../views/audio/form.php';
                return;
            }
            
            // Generate unique filename
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('audio_') . '.' . $fileExtension;
            $uploadPath = $uploadDir . $filename;
            
            // Move uploaded file
            if (!move_uploaded_file($_FILES['audio_file']['tmp_name'], $uploadPath)) {
                $error = "Failed to save uploaded file.";
                include '../views/audio/form.php';
                return;
            }
            
            // Classify audio using AI service
            // For now, we'll use mock classification for testing
            $result = $this->aiService->mockClassifyAudio($uploadPath);
            
            if ($result['success']) {
                // Save detection to database
                $this->detection->sound_type = $result['data']['sound_type'];
                $this->detection->confidence = $result['data']['confidence'];
                $this->detection->status = 'pending';
                $this->detection->location = $_POST['location'] ?? $result['data']['location'];
                $this->detection->audio_file = $uploadPath;
                
                if ($this->detection->createDetection()) {
                    $success = "Audio classified successfully! Detected as " . 
                              ucfirst($result['data']['sound_type']) . 
                              " with " . $result['data']['confidence'] . "% confidence.";
                } else {
                    $error = "Audio classified but failed to save detection record.";
                }
            } else {
                $error = "Failed to classify audio: " . $result['error'];
            }
            
            include '../views/audio/form.php';
        } else {
            // Show upload form
            $this->showUploadForm();
        }
    }
}
?>