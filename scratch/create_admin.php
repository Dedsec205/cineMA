<?php
include '../db_connect.php';

// Change these values to your preferred admin credentials
$new_username = 'superadmin';
$new_email = 'superadmin@example.com';
$new_password = 'admin123'; // The plain text password you want to use
$new_role = 'admin';

// Hash the password securely
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Check if user already exists
$check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$check->bind_param("ss", $new_username, $new_email);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    die("Error: User with this username or email already exists.");
}

// Insert the new admin
$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $new_username, $new_email, $hashed_password, $new_role);

if ($stmt->execute()) {
    echo "<h2>Success!</h2>";
    echo "<p>New admin user created successfully:</p>";
    echo "<ul>
            <li><strong>Username:</strong> $new_username</li>
            <li><strong>Password:</strong> $new_password</li>
            <li><strong>Role:</strong> $new_role</li>
          </ul>";
    echo "<p>You can now <a href='../login.php'>log in here</a>.</p>";
} else {
    echo "Error: " . $stmt->error;
}
?>
