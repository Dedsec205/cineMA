<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cinema_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// Define Base URL for absolute pathing
// Adjust 'cinema' to your folder name if different
define('BASE_URL', 'http://localhost:8080/cineMA/');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Helper function for poster URLs
function getPosterUrl($poster_url) {
    if (empty($poster_url)) {
        return "https://via.placeholder.com/300x450?text=No+Poster";
    }
    // Check if it's an external URL
    if (strpos($poster_url, 'http://') === 0 || strpos($poster_url, 'https://') === 0) {
        return $poster_url;
    }
    // Otherwise, assume it's in the uploads folder
    return BASE_URL . "uploads/" . $poster_url;
}
?>
