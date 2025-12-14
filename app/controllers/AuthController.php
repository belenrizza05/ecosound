<?php
// Authentication controller for ECOSOUND AI
session_start();

class AuthController {
    private $user;
    
    public function __construct($db) {
        include_once dirname(__FILE__) . '/../models/User.php';
        $this->user = new User($db);
    }
    
    // Show login form
    public function showLoginForm() {
        // If user is already logged in, redirect to dashboard
        if(isset($_SESSION['user_id'])) {
            header("Location: ../views/dashboard/index.php");
            exit();
        }
        
        include '../views/auth/login.php';
    }
    
    // Handle login
    public function login() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            // Get user by email
            if($this->user->getUserByEmail($email)) {
                // Validate password
                if($this->user->validatePassword($password)) {
                    // Set session variables
                    $_SESSION['user_id'] = $this->user->id;
                    $_SESSION['user_name'] = $this->user->name;
                    $_SESSION['user_role'] = $this->user->role;
                    
                    // Redirect to dashboard
                    header("Location: ../views/dashboard/index.php");
                    exit();
                } else {
                    $error = "Invalid email or password.";
                }
            } else {
                $error = "Invalid email or password.";
            }
            
            include '../views/auth/login.php';
        } else {
            // Show login form
            $this->showLoginForm();
        }
    }
    
    // Logout
    public function logout() {
        // Unset all session variables
        $_SESSION = array();
        
        // Destroy the session
        session_destroy();
        
        // Redirect to login page
        header("Location: ../../login.php");
        exit();
    }
}
?>