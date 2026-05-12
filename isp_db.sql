-- ============================================================
-- ISP Management System - Database
-- Database Name: isp_db
-- Import this file into phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS isp_db;
USE isp_db;

-- ============================================================
-- TABLE: users (Admin + Customers login)
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: packages
-- ============================================================
CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    speed VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: customers
-- ============================================================
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    customer_code VARCHAR(20) UNIQUE,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    nid VARCHAR(30) NOT NULL,
    package_id INT,
    monthly_bill DECIMAL(10,2),
    connection_date DATE,
    status ENUM('active','inactive','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);

-- ============================================================
-- TABLE: bills
-- ============================================================
CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    bill_month VARCHAR(20) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE,
    paid_date DATE,
    status ENUM('paid','unpaid','overdue') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: tickets (complaints)
-- ============================================================
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending','in_progress','solved') DEFAULT 'pending',
    admin_reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: employees
-- ============================================================
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    role VARCHAR(50) DEFAULT 'Technician',
    salary DECIMAL(10,2),
    join_date DATE,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- SAMPLE DATA: Users
-- Passwords are bcrypt of "password123"
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@isp.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Rahim Uddin', 'rahim@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Karim Hossain', 'karim@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Fatema Begum', 'fatema@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Sumon Ahmed', 'sumon@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Nadia Islam', 'nadia@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Rubel Mia', 'rubel@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Taslima Khatun', 'taslima@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- ============================================================
-- SAMPLE DATA: Packages
-- ============================================================
INSERT INTO packages (name, speed, price, description, status) VALUES
('Basic', '10 Mbps', 400.00, 'Good for light browsing and social media', 'active'),
('Standard', '20 Mbps', 600.00, 'Suitable for HD streaming and regular use', 'active'),
('Smart', '50 Mbps', 900.00, 'Great for multiple devices and gaming', 'active'),
('Premium', '100 Mbps', 1400.00, 'High speed for heavy users and office', 'active'),
('Ultra', '120 Mbps', 1600.00, 'Ultra speed for demanding users', 'active'),
('Pro', '150 Mbps', 1900.00, 'Professional grade internet speed', 'active'),
('SuperFast', '200 Mbps', 2400.00, 'Super fast for businesses and power users', 'active'),
('Gigabit', '250 Mbps', 2900.00, 'Maximum speed for ultimate performance', 'active');

-- ============================================================
-- SAMPLE DATA: Customers
-- ============================================================
INSERT INTO customers (user_id, customer_code, name, phone, email, address, nid, package_id, monthly_bill, connection_date, status) VALUES
(2, 'ISP-1001', 'Rahim Uddin', '01711-111111', 'rahim@gmail.com', 'House 12, Road 4, Mirpur, Dhaka', '1234567890', 3, 900.00, '2024-01-15', 'active'),
(3, 'ISP-1002', 'Karim Hossain', '01722-222222', 'karim@gmail.com', 'Flat 3B, Mohammadpur, Dhaka', '2345678901', 4, 1400.00, '2024-02-01', 'active'),
(4, 'ISP-1003', 'Fatema Begum', '01733-333333', 'fatema@gmail.com', 'Block C, Banani, Dhaka', '3456789012', 2, 600.00, '2024-02-20', 'active'),
(5, 'ISP-1004', 'Sumon Ahmed', '01744-444444', 'sumon@gmail.com', 'Sector 10, Uttara, Dhaka', '4567890123', 5, 1600.00, '2024-03-05', 'active'),
(6, 'ISP-1005', 'Nadia Islam', '01755-555555', 'nadia@gmail.com', 'Gulshan 2, Dhaka', '5678901234', 6, 1900.00, '2024-03-18', 'active'),
(7, 'ISP-1006', 'Rubel Mia', '01766-666666', 'rubel@gmail.com', 'Rayer Bazar, Dhaka', '6789012345', 1, 400.00, '2024-04-01', 'inactive'),
(8, 'ISP-1007', 'Taslima Khatun', '01777-777777', 'taslima@gmail.com', 'Dhanmondi 27, Dhaka', '7890123456', 7, 2400.00, '2024-04-10', 'active');

-- ============================================================
-- SAMPLE DATA: Bills
-- ============================================================
INSERT INTO bills (customer_id, bill_month, amount, due_date, paid_date, status) VALUES
(1, 'January 2025', 900.00, '2025-01-10', '2025-01-08', 'paid'),
(1, 'February 2025', 900.00, '2025-02-10', '2025-02-09', 'paid'),
(1, 'March 2025', 900.00, '2025-03-10', '2025-03-07', 'paid'),
(1, 'April 2025', 900.00, '2025-04-10', NULL, 'unpaid'),
(2, 'January 2025', 1400.00, '2025-01-10', '2025-01-05', 'paid'),
(2, 'February 2025', 1400.00, '2025-02-10', '2025-02-06', 'paid'),
(2, 'March 2025', 1400.00, '2025-03-10', NULL, 'unpaid'),
(3, 'January 2025', 600.00, '2025-01-10', '2025-01-09', 'paid'),
(3, 'February 2025', 600.00, '2025-02-10', '2025-02-10', 'paid'),
(3, 'March 2025', 600.00, '2025-03-10', NULL, 'overdue'),
(4, 'February 2025', 1600.00, '2025-02-10', '2025-02-08', 'paid'),
(4, 'March 2025', 1600.00, '2025-03-10', '2025-03-06', 'paid'),
(4, 'April 2025', 1600.00, '2025-04-10', NULL, 'unpaid'),
(5, 'March 2025', 1900.00, '2025-03-10', '2025-03-09', 'paid'),
(5, 'April 2025', 1900.00, '2025-04-10', NULL, 'unpaid'),
(6, 'April 2025', 400.00, '2025-04-10', NULL, 'overdue'),
(7, 'April 2025', 2400.00, '2025-04-10', '2025-04-07', 'paid');

-- ============================================================
-- SAMPLE DATA: Tickets
-- ============================================================
INSERT INTO tickets (customer_id, subject, message, status, admin_reply) VALUES
(1, 'Slow Internet Speed', 'My internet speed is very slow since yesterday. I am getting only 10 Mbps instead of 50 Mbps. Please fix it.', 'solved', 'We have resolved the issue. Our team fixed the router configuration. Please check your speed now.'),
(2, 'Connection Drops Frequently', 'My internet connection drops every 30 minutes. Very frustrating. Please send a technician.', 'in_progress', 'Our technician will visit your home tomorrow between 10 AM - 12 PM.'),
(3, 'Billing Issue', 'I was charged twice for February 2025. Please refund the extra payment.', 'pending', NULL),
(4, 'Router Not Working', 'The router light is red and no internet. I have tried restarting multiple times.', 'solved', 'The issue was with the main cable. Our team replaced it. Service is now restored.'),
(5, 'Want to Upgrade Package', 'I want to upgrade from Pro to Gigabit package. Please help.', 'pending', NULL);

-- ============================================================
-- SAMPLE DATA: Employees
-- ============================================================
INSERT INTO employees (name, email, phone, role, salary, join_date, status) VALUES
('Md. Arif Hossain', 'arif@isp.com', '01811-111111', 'Senior Technician', 25000.00, '2022-01-15', 'active'),
('Sajib Kumar Das', 'sajib@isp.com', '01822-222222', 'Network Engineer', 35000.00, '2021-06-01', 'active'),
('Mitu Akter', 'mitu@isp.com', '01833-333333', 'Customer Support', 18000.00, '2023-03-10', 'active'),
('Ratan Mia', 'ratan@isp.com', '01844-444444', 'Field Technician', 20000.00, '2022-09-20', 'active'),
('Poly Begum', 'poly@isp.com', '01855-555555', 'Billing Manager', 22000.00, '2023-01-05', 'active'),
('Hasan Ali', 'hasan@isp.com', '01866-666666', 'IT Support', 28000.00, '2021-11-15', 'inactive');
