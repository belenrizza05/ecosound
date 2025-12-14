<?php
// Registration controller for ECOSOUND AI
session_start();

class RegistrationController {
    private $user;
    
    public function __construct($db) {
        include_once dirname(__FILE__) . '/../models/User.php';
        $this->user = new User($db);
    }
    
    // Show registration form
    public function showRegistrationForm() {
        include '../views/auth/register.php';
    }
    
    // Handle registration
    public function register() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $role = $_POST['role'];
            
            // Validation
            if(empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
                $error = "All fields are required.";
                include '../views/auth/register.php';
                return;
            }
            
            if($password !== $confirm_password) {
                $error = "Passwords do not match.";
                include '../views/auth/register.php';
                return;
            }
            
            if(strlen($password) < 6) {
                $error = "Password must be at least 6 characters long.";
                include '../views/auth/register.php';
                return;
            }
            
            // Check if email already exists
            $checkUser = new User($this->user->getConnection());
            if($checkUser->getUserByEmail($email)) {
                $error = "Email already registered. Please use a different email.";
                include '../views/auth/register.php';
                return;
            }
            
            // Create new user
            $this->user->name = $name;
            $this->user->email = $email;
            $this->user->password = password_hash($password, PASSWORD_DEFAULT);
            $this->user->role = $role;
            
            if($this->user->createUser()) {
                $success = "Registration successful! You can now login.";
                // Show login form after successful registration
                include '../views/auth/login.php';
            } else {
                $error = "Registration failed. Please try again.";
                include '../views/auth/register.php';
            }
        } else {
            // Show registration form
            $this->showRegistrationForm();
        }
    }
}
?>