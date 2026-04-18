<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include '../db_connect.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $type = $conn->real_escape_string($_POST['type']);
    $category = $conn->real_escape_string($_POST['category']);
    $year = $conn->real_escape_string($_POST['year']);
    $description = $conn->real_escape_string($_POST['description']);
    $external_link = $conn->real_escape_string($_POST['external_link']);
    $rating = $conn->real_escape_string($_POST['rating']);
    $language = $conn->real_escape_string($_POST['language']);
    
    // Poster Upload Logic
    $poster_url = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_extension = pathinfo($_FILES["poster"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . "_" . preg_replace("/[^a-zA-Z0-9]/", "_", $title) . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $poster_url = $new_filename;
        } else {
            $message = "Error: Failed to upload image.";
        }
    }

    if ($poster_url || !isset($_FILES['poster'])) {
        $sql = "INSERT INTO content (title, type, category, release_year, description, poster_url, external_link, rating, language) 
                VALUES ('$title', '$type', '$category', '$year', '$description', '$poster_url', '$external_link', '$rating', '$language')";

        if ($conn->query($sql)) {
            $message = "Content added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Content - cineMA Admin</title>
    <style>
        /* Minimal inline styles for admin form */
        body { font-family: sans-serif; background: #0b0e11; color: white; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #1a1d23; padding: 30px; border-radius: 12px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #a0a0a0; }
        .form-control { width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 8px; box-sizing: border-box; }
        .btn-primary { background: #f5c518; color: black; border: none; padding: 12px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .nav { margin-bottom: 30px; }
        .nav a { color: #f5c518; text-decoration: none; margin-right: 20px; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="../index.php">View Website</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="report.php" style="color: var(--accent);">Reports</a>
        <a href="logout.php" style="color: #ff4b2b;"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>

    <div class="container">
        <h2>Add New Movie / TV Show</h2>

        <?php if($message): ?>
            <p style="padding:15px; border-radius:8px; background: rgba(245, 197, 24, 0.1); color: #f5c518;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" class="form-control" required>
                        <option value="movie">Movie</option>
                        <option value="tvshow">TV Show</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="Action">Action</option>
                        <option value="Romance">Romance</option>
                        <option value="Thriller">Thriller</option>
                        <option value="Horror">Horror</option>
                        <option value="Psychological">Psychological</option>
                        <option value="Comedy">Comedy</option>
                        <option value="Anime">Anime</option>
                    </select>
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Release Year</label>
                    <input type="number" name="year" class="form-control" value="2024" required>
                </div>
                <div class="form-group">
                    <label>Rating (1.0 - 10.0)</label>
                    <input type="number" name="rating" class="form-control" step="0.1" min="1" max="10" value="8.0" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Language</label>
                    <select name="language" class="form-control" required>
                        <option value="English">English</option>
                        <option value="Tamil">Tamil</option>
                        <option value="Telugu">Telugu</option>
                        <option value="Hindi">Hindi</option>
                        <option value="Kannada">Kannada</option>
                        <option value="Malayalam">Malayalam</option>
                        <option value="Anime - Japanese">Anime - Japanese</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Upload Poster Image</label>
                    <input type="file" name="poster" class="form-control" accept="image/*" required>
                </div>
            </div>

            <div class="form-group">
                <label>External Watch Link (YouTube / Netflix / etc.)</label>
                <input type="url" name="external_link" class="form-control" placeholder="https://...">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="5"></textarea>
            </div>

            <button type="submit" class="btn-primary">Save Content</button>
        </form>
    </div>
</body>
</html>
