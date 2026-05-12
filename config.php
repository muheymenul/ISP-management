<?php
// ============================================================
// Database Configuration
// Edit DB_USER and DB_PASS to match your phpMyAdmin settings
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change this if needed
define('DB_PASS', '');            // Change this if you have a password
define('DB_NAME', 'isp_db');

// Create database connection
function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die(json_encode([
            'success' => false,
            'message' => 'Database connection failed: ' . $conn->connect_error
        ]));
    }
    
    $conn->set_charset("utf8");
    return $conn;
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: Check if admin is logged in
function isAdmin() {
    return isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin';
}

// Helper: Check if customer is logged in
function isCustomer() {
    return isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer';
}

// Helper: Check if any user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper: Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper: JSON response
function jsonResponse($success, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}
?>
