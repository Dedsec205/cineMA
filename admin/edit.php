<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include '../db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $conn->real_escape_string($_GET['id']);
$message = "";

$result = $conn->query("SELECT * FROM content WHERE id='$id'");
if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $type = $conn->real_escape_string($_POST['type']);
    $category = $conn->real_escape_string($_POST['category']);
    $year = $conn->real_escape_string($_POST['year']);
    $description = $conn->real_escape_string($_POST['description']);
    $external_link = $conn->real_escape_string($_POST['external_link']);
    $rating = $conn->real_escape_string($_POST['rating']);
    $language = $conn->real_escape_string($_POST['language']);
    
    $poster_url = $row['poster_url']; // Default to old poster

    // Poster Upload Logic
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_extension = pathinfo($_FILES["poster"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . "_" . preg_replace("/[^a-zA-Z0-9]/", "_", $title) . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $poster_url = $new_filename;
            // Optional: delete old file if it exists
            if (!empty($row['poster_url']) && file_exists($target_dir . $row['poster_url'])) {
                @unlink($target_dir . $row['poster_url']);
            }
        }
    }

    $sql = "UPDATE content SET 
            title='$title', 
            type='$type', 
            category='$category', 
            release_year='$year', 
            description='$description', 
            poster_url='$poster_url', 
            external_link='$external_link',
            rating='$rating',
            language='$language' 
            WHERE id='$id'";

    if ($conn->query($sql)) {
        $message = "Content updated successfully!";
        // Refresh data
        $result = $conn->query("SELECT * FROM content WHERE id='$id'");
        $row = $result->fetch_assoc();
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Content - cineMA Admin</title>
    <style>
        body { font-family: sans-serif; background: #0b0e11; color: white; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #1a1d23; padding: 30px; border-radius: 12px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #a0a0a0; }
        .form-control { width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 8px; box-sizing: border-box; }
        .btn-primary { background: #f5c518; color: black; border: none; padding: 12px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .nav { margin-bottom: 30px; }
        .nav a { color: #f5c518; text-decoration: none; margin-right: 20px; }
        .current-poster { margin-bottom: 10px; width: 100px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="../index.php">View Website</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" style="float: right; color: #ff4b2b;"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>

    <div class="container">
        <h2>Edit Movie / TV Show: <?php echo $row['title']; ?></h2>

        <?php if($message): ?>
            <p style="padding:15px; border-radius:8px; background: rgba(245, 197, 24, 0.1); color: #f5c518;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>" required>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" class="form-control" required>
                        <option value="movie" <?php if($row['type'] == 'movie') echo 'selected'; ?>>Movie</option>
                        <option value="tvshow" <?php if($row['type'] == 'tvshow') echo 'selected'; ?>>TV Show</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <?php 
                        $categories = ['Action', 'Romance', 'Thriller', 'Horror', 'Psychological', 'Comedy', 'Anime'];
                        foreach($categories as $cat) {
                            $selected = ($row['category'] == $cat) ? 'selected' : '';
                            echo "<option value='$cat' $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Release Year</label>
                    <input type="number" name="year" class="form-control" value="<?php echo $row['release_year']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Rating (1.0 - 10.0)</label>
                    <input type="number" name="rating" class="form-control" step="0.1" min="1" max="10" value="<?php echo $row['rating']; ?>" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Language</label>
                    <select name="language" class="form-control" required>
                        <?php 
                        $languages = ['English', 'Tamil', 'Telugu', 'Hindi', 'Kannada', 'Malayalam', 'Anime - Japanese', 'Other'];
                        foreach($languages as $lang) {
                            $selected = ($row['language'] == $lang) ? 'selected' : '';
                            echo "<option value='$lang' $selected>$lang</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Change Poster Image (Optional)</label>
                    <?php if(!empty($row['poster_url'])): ?>
                        <img src="../uploads/<?php echo $row['poster_url']; ?>" class="current-poster" alt="Current Poster"><br>
                    <?php endif; ?>
                    <input type="file" name="poster" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label>External Watch Link</label>
                <input type="url" name="external_link" class="form-control" value="<?php echo htmlspecialchars($row['external_link']); ?>">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <button type="submit" class="btn-primary">Update Content</button>
        </form>
    </div>
</body>
</html>
