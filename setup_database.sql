-- ==========================================
-- BANK OF BANKS - VULNERABLE LAB DATABASE
-- ==========================================

-- 1. Create Database
CREATE DATABASE IF NOT EXISTS vip_bank_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vip_bank_db;

-- 2. Create Users Table
-- Vulnerability Note: We are storing passwords in PLAIN TEXT (VARCHAR) 
-- to demonstrate the risk of not hashing passwords.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Create Transactions Table
-- This table is used for the Search functionality (Reflected XSS / SQLi target)
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    amount DECIMAL(10, 2),
    description VARCHAR(255),
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ==========================================
-- DUMMY DATA POPULATION
-- ==========================================

-- 4. Insert Admins (The targets for the Login Bypass)
-- These users have role = 'admin'
INSERT INTO users (username, password, full_name, role, email) VALUES 
('admin', 'admin123', 'System Administrator', 'admin', 'admin@bankofbanks.local'),
('root_user', 'toor', 'IT Support Root', 'admin', 'support@bankofbanks.local'),
('manager_ahmed', 'BankManager2024!', 'Ahmed Al-Fayed', 'admin', 'ahmed.fayed@bankofbanks.local'),
('sarah_security', 'P@ssw0rd_Secure?', 'Sarah Conner', 'admin', 's.conner@bankofbanks.local');

-- 5. Insert Regular Users (To demonstrate privilege escalation or different data access)
INSERT INTO users (username, password, full_name, role, email) VALUES 
('john_markos', 'password123456', 'John Markos', 'user', 'john@gmail.com'),
('fatima_khalid', 'money_city', 'Fatima Khalid', 'user', 'fatima.k@yahoo.com'),
('crypto_fan', 'bitcoin_moon', 'Satoshi N.', 'user', 'anon@protonmail.com');

-- 6. Insert Transactions (To make the search bar functional)
-- Linking transactions to the regular users
INSERT INTO transactions (user_id, amount, description) VALUES 
(5, 1500.00, 'Monthly Salary Deposit'),
(5, -50.00, 'ATM Withdrawal - Riyadh Branch'),
(6, 5000.00, 'Freelance Project Payment'),
(6, -120.00, 'Grocery Store Purchase'),
(7, -999.99, 'Purchase: Graphics Card'),
(7, 0.01, 'Verification Hold');

