<?php
// AI Service class for ECOSOUND AI
class AIService {
    private $api_url;
    private $api_key;
    
    public function __construct() {
        // Configuration for AI service
        $this->api_url = getenv('AI_API_URL') ?: "http://localhost:5000/api/classify"; // Default URL for local development
        $this->api_key = getenv('AI_API_KEY') ?: "your-api-key-here"; // In production, store this in environment variables
    }
    
    // Classify audio file
    public function classifyAudio($audioFilePath) {
        // Check if file exists
        if (!file_exists($audioFilePath)) {
            return [
                'success' => false,
                'error' => 'Audio file not found'
            ];
        }
        
        // Prepare POST data
        $postData = [
            'audio_file' => new CURLFile($audioFilePath)
        ];
        
        // Initialize cURL
        $ch = curl_init();
        
        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->api_url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->api_key,
                'Accept: application/json'
            ]
        ]);
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        // Close cURL
        curl_close($ch);
        
        // Check for cURL errors
        if ($error) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $error
            ];
        }
        
        // Check HTTP status code
        if ($httpCode !== 200) {
            return [
                'success' => false,
                'error' => 'API Error: HTTP ' . $httpCode,
                'response' => $response
            ];
        }
        
        // Decode JSON response
        $result = json_decode($response, true);
        
        // Check if JSON decoding was successful
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Invalid JSON response: ' . json_last_error_msg(),
                'response' => $response
            ];
        }
        
        // Return successful response
        return [
            'success' => true,
            'data' => $result
        ];
    }
    
    // Stream audio for real-time classification
    public function streamAudioClassification($audioStream) {
        // This would handle real-time streaming classification
        // Implementation would depend on the specific AI service API
        
        // For now, we'll return mock data
        return [
            'success' => true,
            'data' => [
                'sound_type' => 'chainsaw',
                'confidence' => rand(80, 95),
                'timestamp' => date('Y-m-d H:i:s'),
                'location' => 'Sector ' . rand(1, 10)
            ]
        ];
    }
    
    // Get sound categories
    public function getSoundCategories() {
        // This would fetch sound categories from the AI service
        // For now, we'll return mock data
        return [
            'success' => true,
            'data' => [
                ['id' => 1, 'name' => 'chainsaw', 'description' => 'Sound of chainsaws cutting trees'],
                ['id' => 2, 'name' => 'vehicle', 'description' => 'Heavy vehicle sounds in forest areas'],
                ['id' => 3, 'name' => 'explosion', 'description' => 'Explosive sounds that may indicate illegal activities'],
                ['id' => 4, 'name' => 'normal', 'description' => 'Normal forest sounds with no illegal activity']
            ]
        ];
    }
    
    // Mock classification for testing purposes
    public function mockClassifyAudio($audioFilePath) {
        // Simulate API delay
        sleep(1);
        
        // Return mock data
        return [
            'success' => true,
            'data' => [
                'sound_type' => 'chainsaw',
                'confidence' => rand(80, 95),
                'timestamp' => date('Y-m-d H:i:s'),
                'location' => 'Sector ' . rand(1, 10)
            ]
        ];
    }
    
    // Health check for AI service
    public function healthCheck() {
        // Initialize cURL
        $ch = curl_init();
        
        // Set cURL options for health check
        curl_setopt_array($ch, [
            CURLOPT_URL => rtrim($this->api_url, '/classify') . '/health',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->api_key,
                'Accept: application/json'
            ]
        ]);
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        // Close cURL
        curl_close($ch);
        
        // Check for cURL errors
        if ($error) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $error
            ];
        }
        
        // Check HTTP status code
        if ($httpCode !== 200) {
            return [
                'success' => false,
                'error' => 'API Health Check Failed: HTTP ' . $httpCode
            ];
        }
        
        return [
            'success' => true,
            'message' => 'AI Service is healthy'
        ];
    }
}
?>