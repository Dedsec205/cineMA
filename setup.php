<?php
$host = "localhost";
$user = "root";
$pass = "";

// 1. Create Connection to MySQL
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("<div style='color:red; font-family:sans-serif;'>Connection failed: " . $conn->connect_error . "</div>");
}

echo "<div style='font-family:sans-serif; padding: 20px; background: #f0f0f0;'>";
echo "<h2>cineMA System Setup</h2>";

// 2. Create Database
if ($conn->query("CREATE DATABASE IF NOT EXISTS cinema_db")) {
    echo "<p style='color:green;'>✔ Database 'cinema_db' created or already exists.</p>";
} else {
    die("<p style='color:red;'>✘ Error creating database: " . $conn->error . "</p>");
}

$conn->select_db("cinema_db");

// 3. Create Content Table
$sql_content = "CREATE TABLE IF NOT EXISTS content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('movie', 'tvshow') NOT NULL,
    category VARCHAR(100) NOT NULL,
    release_year INT NOT NULL,
    description TEXT,
    poster_url VARCHAR(255),
    external_link VARCHAR(255)
)";

if ($conn->query($sql_content)) {
    echo "<p style='color:green;'>✔ Table 'content' created successfully.</p>";
} else {
    echo "<p style='color:red;'>✘ Error creating table 'content': " . $conn->error . "</p>";
}

// 4. Create Users Table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($sql_users)) {
    echo "<p style='color:green;'>✔ Table 'users' created successfully.</p>";
} else {
    echo "<p style='color:red;'>✘ Error creating table 'users': " . $conn->error . "</p>";
}

// 5. Insert Admin (admin / admin123)
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$sql_admin = "INSERT IGNORE INTO users (username, password) VALUES ('admin', '$admin_pass')";
$conn->query($sql_admin);
echo "<p style='color:green;'>✔ Default Admin created (User: admin / Pass: admin123).</p>";

// 6. Insert Sample Data (Only if empty)
$check_content = $conn->query("SELECT COUNT(*) as count FROM content");
$count = $check_content->fetch_assoc()['count'];

if ($count == 0) {
    $sql_sample = "INSERT INTO content (title, type, category, release_year, description, poster_url, external_link) VALUES
    ('Inception', 'movie', 'Action', 2010, 'A thief who steals corporate secrets...', 'inception.jpg', 'https://www.netflix.com'),
    ('Vikram', 'movie', 'Action', 2022, 'A special agent investigates a murder...', 'vikram.jpg', 'https://www.hotstar.com'),
    ('RRR', 'movie', 'Action', 2022, 'A fictitious story about two legendary revolutionaries...', 'rrr.jpg', 'https://www.netflix.com'),
    ('KGF: Chapter 1', 'movie', 'Action', 2018, 'Rocky, a young man, seeks power and wealth...', 'kgf.jpg', 'https://www.primevideo.com'),
    ('Breaking Bad', 'tvshow', 'Thriller', 2008, 'A high school chemistry teacher...', 'breakingbad.jpg', 'https://www.netflix.com')";
    
    if ($conn->query($sql_sample)) {
        echo "<p style='color:green;'>✔ Sample data inserted successfully.</p>";
    }
} else {
    echo "<p style='color:orange;'>ℹ Sample data already exists, skipping insertion.</p>";
}

echo "<hr>";
echo "<p><strong>Setup complete!</strong> You can now visit the <a href='index.php'>Home Page</a>.</p>";
echo "<p style='color:red;'><em>Security Notice: Please delete this 'setup.php' file from your server now.</em></p>";
echo "</div>";

$conn->close();
?>
