<?php
session_start();

// Database configuration
$DB_HOST = "localhost";
$DB_USER ="root";
$DB_PASS = "";
$DB_NAME= "car_rental";
// Create connection
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");
?>