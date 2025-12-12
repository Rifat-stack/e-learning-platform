<?php
// config.php
session_start();
include 'db.php';

// Base URL
define('BASE_URL', 'http://localhost/e-learning-platform/');

// Check if user is logged in (for protected pages)
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}
?>