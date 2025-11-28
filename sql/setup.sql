-- Travel Wishlist CMS Database Setup
-- Run this script to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS travel_wishlist CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travel_wishlist;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Create destinations table
CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    description TEXT,
    notes TEXT,
    target_date DATE NULL,
    status ENUM('planned', 'in_progress', 'visited') DEFAULT 'planned',
    image_filename VARCHAR(255) NULL,
    priority INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_target_date (target_date)
);

-- Create travel_goals table for additional goal tracking
CREATE TABLE IF NOT EXISTS travel_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    goal_type ENUM('budget', 'duration', 'activities', 'accommodation', 'other') NOT NULL,
    goal_description TEXT NOT NULL,
    target_value VARCHAR(100) NULL,
    is_completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    INDEX idx_user_destination (user_id, destination_id),
    INDEX idx_goal_type (goal_type)
);

-- Insert sample data for testing
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('demo_user', 'demo@example.com', '$2y$10$0PTM9HE0RNKllEldyaCYCOJLyLrsF2oUVdMAUzpRVfL0VuaeF6fRm', 'Demo', 'User'),

-- Insert sample destinations
INSERT INTO destinations (user_id, name, country, description, notes, target_date, status, priority) VALUES
(1, 'Tokyo', 'Japan', 'Experience the vibrant culture and amazing food of Tokyo', 'Must visit Shibuya crossing and try authentic ramen', '2024-12-15', 'planned', 1),
(1, 'Santorini', 'Greece', 'Beautiful Greek island with stunning sunsets', 'Book accommodation in Oia for best sunset views', '2024-08-20', 'in_progress', 2),
(1, 'Machu Picchu', 'Peru', 'Ancient Incan citadel high in the Andes Mountains', 'Need to book Inca Trail trek in advance', '2025-03-10', 'planned', 1),
(2, 'Bali', 'Indonesia', 'Tropical paradise with beautiful beaches and temples', 'Visit during dry season (April-October)', '2024-11-05', 'planned', 1);

-- Insert sample travel goals
INSERT INTO travel_goals (user_id, destination_id, goal_type, goal_description, target_value) VALUES
(1, 1, 'budget', 'Total trip budget including flights and accommodation', '$3000'),
(1, 1, 'duration', 'Length of stay in Tokyo', '10 days'),
(1, 1, 'activities', 'Must-do activities in Tokyo', 'Visit temples, try street food, see cherry blossoms'),
(1, 2, 'budget', 'Budget for Santorini trip', '$2500'),
(1, 2, 'accommodation', 'Type of accommodation preferred', 'Boutique hotel with caldera view');

-- Create indexes for better performance
CREATE INDEX idx_destinations_user_status ON destinations(user_id, status);
CREATE INDEX idx_destinations_target_date ON destinations(target_date);
CREATE INDEX idx_goals_completion ON travel_goals(is_completed);

-- Show table structure
DESCRIBE users;
DESCRIBE destinations;
DESCRIBE travel_goals;

