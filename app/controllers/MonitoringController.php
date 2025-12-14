<?php
// Monitoring controller for ECOSOUND AI
session_start();

class MonitoringController {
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
    
    // Show real-time monitoring dashboard
    public function showMonitoringDashboard() {
        // Get recent detections for real-time display
        $stmt = $this->detection->getRecentDetections(50);
        $detections = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get detection statistics
        $total_detections = $this->getTotalDetections();
        $confirmed_detections = $this->getConfirmedDetections();
        $pending_detections = $this->getPendingDetections();
        
        // Get alert statistics
        $high_priority_alerts = $this->getHighPriorityAlerts();
        $medium_priority_alerts = $this->getMediumPriorityAlerts();
        $low_priority_alerts = $this->getLowPriorityAlerts();
        $resolved_alerts = $this->getResolvedAlerts();
        
        include '../views/monitoring/dashboard.php';
    }
    
    // Show alerts dashboard
    public function showAlertsDashboard() {
        // Get recent detections for alerts display
        $stmt = $this->detection->getRecentDetections(50);
        $detections = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get alert statistics
        $high_priority_alerts = $this->getHighPriorityAlerts();
        $medium_priority_alerts = $this->getMediumPriorityAlerts();
        $low_priority_alerts = $this->getLowPriorityAlerts();
        $resolved_alerts = $this->getResolvedAlerts();
        
        include '../views/alerts/dashboard.php';
    }
    
    // Get real-time updates (AJAX endpoint)
    public function getRealTimeUpdates() {
        // For real-time updates, we would typically use WebSockets or long polling
        // For this implementation, we'll simulate real-time updates with a simple AJAX call
        
        // Get the latest detections
        $stmt = $this->detection->getRecentDetections(10);
        $detections = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'detections' => $detections,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit();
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
    
    // Get high priority alerts (confidence > 90)
    private function getHighPriorityAlerts() {
        $query = "SELECT COUNT(*) as total FROM detections WHERE confidence > 90";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get medium priority alerts (confidence 70-90)
    private function getMediumPriorityAlerts() {
        $query = "SELECT COUNT(*) as total FROM detections WHERE confidence BETWEEN 70 AND 90";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get low priority alerts (confidence < 70)
    private function getLowPriorityAlerts() {
        $query = "SELECT COUNT(*) as total FROM detections WHERE confidence < 70";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get resolved alerts
    private function getResolvedAlerts() {
        $query = "SELECT COUNT(*) as total FROM detections WHERE status = 'false_positive'";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>