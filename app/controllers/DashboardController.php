<?php
// Dashboard controller for ECOSOUND AI
session_start();

class DashboardController {
    private $detection;
    
    public function __construct($db) {
        // Check if user is logged in
        if(!isset($_SESSION['user_id'])) {
            header("Location: ../../login.php");
            exit();
        }
        
        include_once dirname(__FILE__) . '/../models/Detection.php';
        $this->detection = new Detection($db);
    }
    
    // Show dashboard
    public function showDashboard() {
        // Get recent detections
        $stmt = $this->detection->getRecentDetections(10);
        $detections = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get detection statistics
        $total_detections = $this->getTotalDetections();
        $confirmed_detections = $this->getConfirmedDetections();
        $pending_detections = $this->getPendingDetections();
        
        include '../views/dashboard/index.php';
    }
    
    // Get total detections
    private function getTotalDetections() {
        $query = "SELECT COUNT(*) as total FROM detections";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get confirmed detections
    private function getConfirmedDetections() {
        $query = "SELECT COUNT(*) as total FROM detections WHERE status = 'confirmed'";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get pending detections
    private function getPendingDetections() {
        $query = "SELECT COUNT(*) as total FROM detections WHERE status = 'pending'";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>