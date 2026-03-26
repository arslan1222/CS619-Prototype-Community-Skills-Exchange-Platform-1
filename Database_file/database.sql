-- Create Database
CREATE DATABASE IF NOT EXISTS skills_exchange;
USE skills_exchange;

-- Users Table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    location VARCHAR(100),
    bio TEXT,
    profile_image VARCHAR(255),
    role ENUM('user', 'admin', 'editor') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(50) NOT NULL,
    category_description TEXT,
    icon VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Skills Table (Offered Skills)
CREATE TABLE skills (
    skill_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    category_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    skill_level ENUM('Beginner', 'Intermediate', 'Expert') DEFAULT 'Beginner',
    location VARCHAR(100),
    availability TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
);

-- Skill Requests Table (Needed Skills)
CREATE TABLE skill_requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    category_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    preferred_level ENUM('Beginner', 'Intermediate', 'Expert'),
    location VARCHAR(100),
    status ENUM('open', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
);

-- Bookings Table
CREATE TABLE bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    skill_id INT,
    requester_id INT,
    provider_id INT,
    booking_date DATE,
    time_slot VARCHAR(50),
    message TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (skill_id) REFERENCES skills(skill_id) ON DELETE CASCADE,
    FOREIGN KEY (requester_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (provider_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT UNIQUE,
    reviewer_id INT,
    reviewee_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (reviewee_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Notifications Table
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    type VARCHAR(50),
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Insert Default Categories
INSERT INTO categories (category_name, category_description, icon) VALUES
('IT & Programming', 'Web development, programming, software skills', 'fa-laptop-code'),
('Arts & Creativity', 'Drawing, painting, photography, design', 'fa-palette'),
('Education & Tutoring', 'Teaching, tutoring, academic help', 'fa-graduation-cap'),
('Household & DIY', 'Home repairs, gardening, cooking', 'fa-tools'),
('Language & Communication', 'Language learning, public speaking', 'fa-language'),
('Business & Management', 'Project management, leadership', 'fa-chart-line'),
('Personal Development', 'Time management, stress management', 'fa-heart'),
('Music & Performance', 'Music lessons, instruments, singing', 'fa-music');

-- Insert Admin User (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@skills-exchange.com', '$2y$10$YourHashedPasswordHere', 'System Administrator', 'admin');

-- Insert Sample Users
INSERT INTO users (username, email, password, full_name, phone, location, bio, role) VALUES
('john_doe', 'john@example.com', '$2y$10$YourHashedPasswordHere', 'John Doe', '1234567890', 'New York', 'I love teaching programming', 'user'),
('jane_smith', 'jane@example.com', '$2y$10$YourHashedPasswordHere', 'Jane Smith', '0987654321', 'Los Angeles', 'Professional photographer', 'user');