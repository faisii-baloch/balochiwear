-- phpMyAdmin SQL Dump
-- version 5.2.x
-- Host: localhost
-- Generation Time: 2026-08-06 00:00:00
-- Server version: 8.0.x
-- PHP Version: 8.2.x

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS balochi_wear;
USE balochi_wear;

-- --------------------------------------------------------
-- Table structure for table `admins`
-- --------------------------------------------------------
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('super_admin','admin') NOT NULL DEFAULT 'admin',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `services`
-- --------------------------------------------------------
CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) DEFAULT 0.00,
  image VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `contacts`
-- --------------------------------------------------------
CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  address TEXT DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  order_number VARCHAR(50) NOT NULL UNIQUE,
  quantity INT NOT NULL DEFAULT 1,
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status ENUM('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_orders_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `newsletter`
-- --------------------------------------------------------
CREATE TABLE newsletter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL UNIQUE,
  status ENUM('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Sample data for `admins`
-- --------------------------------------------------------
INSERT INTO admins (full_name, email, password, role, status) VALUES
('Ali Khan', 'ali@balochiwear.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'active'),
('Sara Baloch', 'sara@balochiwear.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- --------------------------------------------------------
-- Sample data for `services`
-- --------------------------------------------------------
INSERT INTO services (title, description, price, image, status) VALUES
('Bespoke Tailoring', 'Custom made-to-measure clothing with premium finishing and elegant fit.', 1500.00, 'tailoring.jpg', 'active'),
('Wedding Styling', 'Luxury styling for weddings and grand celebrations.', 2500.00, 'wedding.jpg', 'active'),
('Fashion Consultation', 'Personalized consultation for color, fabric, and silhouette selection.', 800.00, 'consultation.jpg', 'active');

-- --------------------------------------------------------
-- Sample data for `contacts`
-- --------------------------------------------------------
INSERT INTO contacts (full_name, email, subject, message, status) VALUES
('Hassan Raza', 'hassan@example.com', 'Wedding Outfit Inquiry', 'I would like to book a tailored wedding outfit for my ceremony.', 'new'),
('Nadia Shah', 'nadia@example.com', 'Consultation Request', 'Please let me know available consultation slots next week.', 'read');

-- --------------------------------------------------------
-- Sample data for `users`
-- --------------------------------------------------------
INSERT INTO users (full_name, email, phone, password, address, status) VALUES
('Amanullah Baloch', 'aman@example.com', '+923001112233', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Karachi, Pakistan', 'active'),
('Mariam Qureshi', 'mariam@example.com', '+923004445566', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lahore, Pakistan', 'active');

-- --------------------------------------------------------
-- Sample data for `orders`
-- --------------------------------------------------------
INSERT INTO orders (user_id, service_id, order_number, quantity, total_amount, status, notes) VALUES
(1, 1, 'ORD-1001', 1, 1500.00, 'pending', 'Need fitting appointment soon.'),
(2, 2, 'ORD-1002', 1, 2500.00, 'processing', 'Wedding event in two weeks.'),
(1, 3, 'ORD-1003', 2, 1600.00, 'completed', 'Consultation package purchased for family members.');

-- --------------------------------------------------------
-- Sample data for `newsletter`
-- --------------------------------------------------------
INSERT INTO newsletter (email, status) VALUES
('subscriber1@example.com', 'subscribed'),
('subscriber2@example.com', 'subscribed'),
('subscriber3@example.com', 'unsubscribed');

COMMIT;
