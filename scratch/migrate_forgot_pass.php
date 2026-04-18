<?php
include 'db_connect.php';

// Add reset_token column
$check_token = $conn->query("SHOW COLUMNS FROM users LIKE 'reset_token'");
if ($check_token->num_rows == 0) {
    echo "Adding reset_token column...\n";
    $conn->query("ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) DEFAULT NULL");
}

// Add reset_expiry column
$check_expiry = $conn->query("SHOW COLUMNS FROM users LIKE 'reset_expiry'");
if ($check_expiry->num_rows == 0) {
    echo "Adding reset_expiry column...\n";
    $conn->query("ALTER TABLE users ADD COLUMN reset_expiry DATETIME DEFAULT NULL");
}

echo "Database Migration Completed Successfully.";
?>
