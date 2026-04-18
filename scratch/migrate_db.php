<?php
include 'db_connect.php';

// Add role column if not exists
$check_role = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($check_role->num_rows == 0) {
    echo "Adding role column...\n";
    $conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(50) DEFAULT 'user'");
}

// Add email column if not exists
$check_email = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
if ($check_email->num_rows == 0) {
    echo "Adding email column...\n";
    $conn->query("ALTER TABLE users ADD COLUMN email VARCHAR(255) AFTER username");
}

// Update admin role
echo "Updating admin role...\n";
$conn->query("UPDATE users SET role = 'admin' WHERE username = 'admin'");

echo "Migration completed successfully.";
?>
