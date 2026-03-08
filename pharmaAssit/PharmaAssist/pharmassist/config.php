<?php
// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pharmacydb');

// Connect to database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Currency symbol
define('CURRENCY', 'UGX');

// Helper function to format currency
function format_currency($amount) {
    return CURRENCY . ' ' . number_format($amount, 0);
}

// Helper function to format date
function format_date($date) {
    return date('d/m/Y', strtotime($date));
}
?>