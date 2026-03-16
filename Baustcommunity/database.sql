-- SQL script to create database and tables for Community Center Booking System with Admin Panel

-- 1. Create database
CREATE DATABASE IF NOT EXISTS community_center;
USE community_center;

-- 2. Users table (with admin flag)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Facilities table
CREATE TABLE IF NOT EXISTS facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    facility_id INT NOT NULL,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    attendees INT NOT NULL,
    purpose TEXT NOT NULL,
    requirements TEXT,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_facility FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Sample facilities
INSERT INTO facilities (name, description, capacity) VALUES
('Dr. Aazad miya hall', 'Large hall suitable for conferences, seminars and cultural events.', 200),
('Class Room', 'Classroom for club meetings, small workshops and group study.', 60),
('Computer Lab', 'Lab with computers for IT training and coding workshops.', 60),
('BAUST Cafeteria', 'Cafeteria space suitable for fairs, exhibitions and community events.', 150);

-- 6. Default admin user
-- Password for this admin is: admin123
INSERT INTO users (name, email, phone, password_hash, is_admin, created_at) VALUES
('System Admin', 'admin@example.com', '0000000000', '$2y$10$gTVzO3FxdTj2FqLYL7sMuOgJIMgWluYscP9bgwTSmh2Xohwd23qD.', 1, NOW());
