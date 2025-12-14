<?php
// Settings controller for ECOSOUND AI
session_start();

class SettingsController {
    private $conn;
    
    public function __construct($db) {
        // Check if user is logged in
        if(!isset($_SESSION['user_id'])) {
            header("Location: ../../login.php");
            exit();
        }
        
        // Check if user is admin
        if($_SESSION['user_role'] !== 'admin') {
            header("Location: ../views/dashboard/index.php");
            exit();
        }
        
        $this->conn = $db;
    }
    
    // Show settings page
    public function showSettings() {
        // Get current settings
        $settings = $this->getSystemSettings();
        $categories = $this->getSoundCategories();
        
        include '../views/settings/index.php';
    }
    
    // Update system settings
    public function updateSettings() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $confidence_threshold = $_POST['confidence_threshold'] ?? 80.00;
            
            // Update settings in database
            $query = "UPDATE system_settings SET confidence_threshold = :threshold WHERE id = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':threshold', $confidence_threshold);
            
            if($stmt->execute()) {
                $success = "Settings updated successfully!";
            } else {
                $error = "Failed to update settings.";
            }
        }
        
        // Refresh settings and show page
        $settings = $this->getSystemSettings();
        $categories = $this->getSoundCategories();
        include '../views/settings/index.php';
    }
    
    // Get system settings
    private function getSystemSettings() {
        $query = "SELECT * FROM system_settings WHERE id = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get sound categories
    private function getSoundCategories() {
        $query = "SELECT * FROM sound_categories ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Add new sound category
    public function addCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['category_name'] ?? '';
            $description = $_POST['category_description'] ?? '';
            
            if (!empty($name)) {
                $query = "INSERT INTO sound_categories (name, description) VALUES (:name, :description)";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':description', $description);
                
                if($stmt->execute()) {
                    $success = "Category added successfully!";
                } else {
                    $error = "Failed to add category.";
                }
            } else {
                $error = "Category name is required.";
            }
        }
        
        // Refresh data and show page
        $settings = $this->getSystemSettings();
        $categories = $this->getSoundCategories();
        include '../views/settings/index.php';
    }
}
?>