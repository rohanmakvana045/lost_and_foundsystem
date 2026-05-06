-- ============================================
-- FindIt Lost & Found System - Database Schema
-- Compatible with: InfinityFree MySQL / XAMPP
-- Database: if0_41697134_findit_db (InfinityFree)
--           findit_db (Local XAMPP)
-- ============================================

-- NOTE: On InfinityFree, you CANNOT create databases via SQL.
-- Create the database manually from the InfinityFree control panel first.
-- Then import this SQL file via phpMyAdmin.

-- For local XAMPP only (uncomment if needed):
-- CREATE DATABASE IF NOT EXISTS findit_db;
-- USE findit_db;

-- ============================================
-- 1. Users Table
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    user_type       ENUM('student', 'faculty') DEFAULT 'student',
    gender          ENUM('male', 'female', 'other') DEFAULT 'other',
    register_number VARCHAR(50) UNIQUE NOT NULL,
    faculty         VARCHAR(100) NOT NULL,
    phone           VARCHAR(20) NOT NULL,
    username        VARCHAR(100) UNIQUE NOT NULL,
    password        VARCHAR(255) NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 2. Lost Items Table
-- ============================================
CREATE TABLE IF NOT EXISTS lost_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    location    VARCHAR(255),
    date        DATE,
    image       VARCHAR(255) DEFAULT NULL,
    user_id     INT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 3. Found Items Table
-- ============================================
CREATE TABLE IF NOT EXISTS found_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    location    VARCHAR(255),
    date        DATE,
    image       VARCHAR(255) DEFAULT NULL,
    user_id     INT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 4. AI Item Matches Table
-- (Used by process_lost.php & process_found.php
--  for AI Smart Match functionality)
-- ============================================
CREATE TABLE IF NOT EXISTS item_matches (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    lost_id       INT NOT NULL,
    found_id      INT NOT NULL,
    match_percent DECIMAL(5,2) DEFAULT 0.00,
    status        VARCHAR(50) DEFAULT 'Pending',
    lost_title    VARCHAR(255),
    found_title   VARCHAR(255),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lost_id) REFERENCES lost_items(id) ON DELETE CASCADE,
    FOREIGN KEY (found_id) REFERENCES found_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 5. Admin Users Table
-- ============================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 6. Admin Logs Table
-- Records admin actions for audit trail
-- ============================================
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 7. Report Actions Table
-- Logs admin actions on user reports, lost/found items, and match records
-- ============================================
CREATE TABLE IF NOT EXISTS report_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    report_type ENUM('user','lost','found','match') NOT NULL,
    report_id INT NOT NULL,
    action ENUM('approve','delete','reject') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Indexes for admin tables
-- ============================================
CREATE INDEX idx_admin_username ON admin_users(username);
CREATE INDEX idx_admin_logs_admin ON admin_logs(admin_id);
CREATE INDEX idx_report_actions_admin ON report_actions(admin_id);

-- End of admin related schema additions
