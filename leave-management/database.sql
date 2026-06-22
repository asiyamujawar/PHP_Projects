-- CREATE DATABASE
CREATE DATABASE IF NOT EXISTS leave_management;

USE leave_management;

-- USERS TABLE (AUTH + RBAC)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','employee') DEFAULT 'employee',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- LEAVES TABLE (CRUD CORE)
CREATE TABLE leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    leave_type VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT,
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- OPTIONAL: ADMIN SEED USER (FOR TESTING)
INSERT INTO users (name, email, password, role)
VALUES (
    'Admin',
    'admin@gmail.com',
    -- password = 123456 (hashed version)
    '$2y$10$u1fYpQ8x9b7ZqvJcQm4G8eG6hYg1z9k8vQp2mXlF5rKcJ0a9sT1eW',
    'admin'
);