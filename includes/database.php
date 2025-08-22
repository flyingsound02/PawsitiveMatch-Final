<?php
// includes/database.php

// Use __DIR__ to ensure the path is correct regardless of where this file is included from
require_once __DIR__ . '/db_config.php';

// Create a new database connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check for connection errors
if ($conn->connect_error) {
    // Log the error to the server's error log for security and debugging.
    error_log("Database connection failed: " . $conn->connect_error);
    // Display a generic error message to the user.
    die("Sorry, we are experiencing technical difficulties. Please try again later.");
}

// Set the character set to utf8mb4 for better compatibility (optional but recommended)
if (!$conn->set_charset('utf8mb4')) {
    error_log('Error loading character set utf8mb4: ' . $conn->error);
    // Depending on the application, you might want to die here or just log the error.
}

// The $conn object is now available to any script that includes this file.
?>
