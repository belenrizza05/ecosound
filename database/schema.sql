-- ECOSOUND AI Database Schema
-- MySQL Database

-- Create database
CREATE DATABASE IF NOT EXISTS ecoosound_ai;
USE ecoosound_ai;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'forest_monitor') NOT NULL DEFAULT 'forest_monitor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sound categories table
CREATE TABLE sound_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT
);

-- Detections table
CREATE TABLE detections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sound_type VARCHAR(50) NOT NULL,
    confidence DECIMAL(5,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'false_positive') NOT NULL DEFAULT 'pending',
    detected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    location VARCHAR(100),
    audio_file VARCHAR(255)
);

-- System settings table
CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    confidence_threshold DECIMAL(5,2) NOT NULL DEFAULT 80.00
);

-- Insert default sound categories
INSERT INTO sound_categories (name, description) VALUES
('chainsaw', 'Sound of chainsaws cutting trees'),
('vehicle', 'Heavy vehicle sounds in forest areas'),
('explosion', 'Explosive sounds that may indicate illegal activities'),
('normal', 'Normal forest sounds with no illegal activity');

-- Insert default system settings
INSERT INTO system_settings (confidence_threshold) VALUES (80.00);

-- Insert default users
-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@ecoosound.ai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Forest Monitor user (password: monitor123)
INSERT INTO users (name, email, password, role) VALUES 
('Forest Monitor', 'monitor@ecoosound.ai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'forest_monitor');