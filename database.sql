-- MediaAV Order Distribution Tool Database Schema
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS u325342171_mediaav_orders CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE u325342171_mediaav_orders;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id VARCHAR(50) PRIMARY KEY,
    title VARCHAR(255),
    description TEXT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    hourly DECIMAL(10,2),
    travel DECIMAL(10,2),
    meal DECIMAL(10,2),
    free1_label VARCHAR(255),
    free1_val TEXT,
    free2_label VARCHAR(255),
    free2_val TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Responses table
CREATE TABLE IF NOT EXISTS responses (
    id VARCHAR(50) PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    order_id VARCHAR(50) NOT NULL,
    response ENUM('yes', 'maybe', 'no') NOT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_order (user_id, order_id)
);

-- Insert default admin user (password: admin123)
INSERT IGNORE INTO users (id, name, username, password, role) 
VALUES ('u_admin', 'Administrator', 'admin', '$2y$10$M4aeYw3/kdqrHkyT3L5NSuDw1OWpxqGJKdj/oeAt7Te.fFpFc6ILK', 'admin');
