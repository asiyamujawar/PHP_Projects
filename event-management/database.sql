CREATE DATABASE IF NOT EXISTS event_management;

USE event_management;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'attendee') DEFAULT 'attendee',
    event_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE SET NULL
);

INSERT INTO events (title, description, event_date, location) VALUES 
('Tech Conference 2026', 'Annual technology conference featuring the latest innovations', '2026-08-15', 'Grand Hall, New York'),
('Marketing Summit', 'Strategic marketing workshop and networking event', '2026-09-10', 'Convention Center, Los Angeles'),
('Product Launch Gala', 'Exclusive product unveiling and celebration evening', '2026-10-05', 'Rooftop Venue, Chicago'),
('Developer Hackathon', '48-hour coding competition for software developers', '2026-11-20', 'Innovation Hub, San Francisco');

INSERT INTO attendees (name, email, password, role, event_id) VALUES 
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'attendee', 1),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'attendee', 2);
