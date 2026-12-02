<?php
/**
 * Database Configuration for Krishi Sangam
 * 
 * @author Full-Stack Development
 * @version 1.0
 */

// Database credentials (XAMPP default)
define('DB_HOST', 'localhost');
define('DB_NAME', 'krishi_sangam');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connection using mysqli with utf8mb4 for full Unicode support
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for emoji and Indian language support
$conn->set_charset("utf8mb4");