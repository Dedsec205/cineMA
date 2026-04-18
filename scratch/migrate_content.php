<?php
include 'db_connect.php';

// Add rating column
$check_rating = $conn->query("SHOW COLUMNS FROM content LIKE 'rating'");
if ($check_rating->num_rows == 0) {
    echo "Adding rating column...\n";
    $conn->query("ALTER TABLE content ADD COLUMN rating DECIMAL(3,1) NOT NULL DEFAULT 8.0");
}

// Add language column
$check_language = $conn->query("SHOW COLUMNS FROM content LIKE 'language'");
if ($check_language->num_rows == 0) {
    echo "Adding language column...\n";
    $conn->query("ALTER TABLE content ADD COLUMN language VARCHAR(100) NOT NULL DEFAULT 'English'");
}

// Update existing records based on their current context (optional but nice)
$conn->query("UPDATE content SET language = 'Tamil' WHERE id IN (34, 35, 36)");
$conn->query("UPDATE content SET language = 'Telugu' WHERE id IN (38, 39, 40)");
$conn->query("UPDATE content SET language = 'Kannada' WHERE id IN (42, 43, 44)");
$conn->query("UPDATE content SET language = 'Japanese' WHERE id IN (46, 47)");

echo "Database Migration Completed Successfully.";
?>
