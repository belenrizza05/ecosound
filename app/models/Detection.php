<?php
// Detection model for ECOSOUND AI
class Detection {
    // Database connection
    private $conn;
    private $table_name = "detections";

    // Properties
    public $id;
    public $sound_type;
    public $confidence;
    public $status;
    public $detected_at;
    public $location;
    public $audio_file;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // Get database connection
    public function getConnection() {
        return $this->conn;
    }

    // Get all detections
    public function getAllDetections() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY detected_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get recent detections
    public function getRecentDetections($limit = 10) {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY detected_at DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // Get detections by status
    public function getDetectionsByStatus($status) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE status = ? ORDER BY detected_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->execute();
        return $stmt;
    }

    // Create a new detection
    public function createDetection() {
        $query = "INSERT INTO " . $this->table_name . " SET sound_type=:sound_type, confidence=:confidence, status=:status, location=:location, audio_file=:audio_file";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->sound_type = htmlspecialchars(strip_tags($this->sound_type));
        $this->confidence = htmlspecialchars(strip_tags($this->confidence));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->audio_file = htmlspecialchars(strip_tags($this->audio_file));
        
        // Bind values
        $stmt->bindParam(":sound_type", $this->sound_type);
        $stmt->bindParam(":confidence", $this->confidence);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":audio_file", $this->audio_file);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>