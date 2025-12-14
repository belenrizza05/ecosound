<?php
// Reports controller for ECOSOUND AI
session_start();

class ReportsController {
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
    
    // Show reports dashboard
    public function showReports() {
        // Get report data
        $reportData = $this->getReportData();
        $detectionStats = $this->getDetectionStatistics();
        
        include '../views/reports/dashboard.php';
    }
    
    // Generate CSV report
    public function generateCSVReport() {
        // Get all detections
        $stmt = $this->detection->getAllDetections();
        $detections = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="ecoosound_detections_' . date('Y-m-d') . '.csv"');
        
        // Create file pointer
        $fp = fopen('php://output', 'wb');
        
        // Add CSV headers
        fputcsv($fp, ['ID', 'Sound Type', 'Confidence', 'Status', 'Detected At', 'Location']);
        
        // Add data rows
        foreach ($detections as $detection) {
            fputcsv($fp, [
                $detection['id'],
                $detection['sound_type'],
                $detection['confidence'],
                $detection['status'],
                $detection['detected_at'],
                $detection['location']
            ]);
        }
        
        // Close file pointer
        fclose($fp);
        exit();
    }
    
    // Generate PDF report
    public function generatePDFReport() {
        // In a real implementation, this would generate a PDF report
        // For now, we'll just redirect to the reports page with a message
        header("Location: ../views/reports/index.php?pdf_generated=true");
        exit();
    }
    
    // Get report data
    private function getReportData() {
        // Get detections grouped by date
        $query = "SELECT DATE(detected_at) as date, 
                         COUNT(*) as total_detections,
                         SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                         SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                         AVG(confidence) as avg_confidence
                  FROM detections 
                  GROUP BY DATE(detected_at)
                  ORDER BY date DESC
                  LIMIT 30";
        
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get detection statistics
    private function getDetectionStatistics() {
        $stats = [];
        
        // Total detections
        $query = "SELECT COUNT(*) as total FROM detections";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total'] = $row['total'];
        
        // Confirmed detections
        $query = "SELECT COUNT(*) as total FROM detections WHERE status = 'confirmed'";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['confirmed'] = $row['total'];
        
        // Pending detections
        $query = "SELECT COUNT(*) as total FROM detections WHERE status = 'pending'";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['pending'] = $row['total'];
        
        // False positive detections
        $query = "SELECT COUNT(*) as total FROM detections WHERE status = 'false_positive'";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['false_positive'] = $row['total'];
        
        // Average confidence
        $query = "SELECT AVG(confidence) as avg_confidence FROM detections";
        $stmt = $this->detection->getConnection()->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['avg_confidence'] = round($row['avg_confidence'], 2);
        
        return $stats;
    }
}
?>