<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include 'db_connect.php';


$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $release_year = (int)$_POST['release_year'];
    $rating = (float)$_POST['rating'];
    $description = $conn->real_escape_string($_POST['description']);
    $type = $conn->real_escape_string($_POST['type']);
    $trailer_link = $conn->real_escape_string($_POST['trailer_link']);
    $available_on = $conn->real_escape_string($_POST['available_on'] ?? '');
    
    // File upload handling
    $poster = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['poster']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . $filename;
            $destination = "uploads/" . $new_filename;
            
            if (move_uploaded_file($_FILES['poster']['tmp_name'], $destination)) {
                $poster = $new_filename;
            } else {
                $message = "<div class='alert'>Failed to upload image.</div>";
            }
        } else {
            $message = "<div class='alert'>Invalid image format. Needs to be jpg, png or gif.</div>";
        }
    }

    if (empty($message)) {
        $sql = "INSERT INTO movies (title, genre, release_year, rating, description, type, poster, trailer_link, available_on) 
                VALUES ('$title', '$genre', $release_year, $rating, '$description', '$type', '$poster', '$trailer_link', '$available_on')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>Movie added successfully!</div>";
        } else {
            $message = "<div class='alert'>Error: " . $conn->error . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie - cineMA</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="nav-links">
            <a href="index.php">cineMA</a>
            <a href="add_movie.php" style="background-color: #bb86fc; color: #121212;">Add Movie/Show</a>
        </div>

    </div>

    <div class="container">
        <div class="form-container">
            <h2>Add New Movie or TV Show</h2>
            <?php echo $message; ?>
            <form action="add_movie.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" required>
                        <option value="Movie">Movie</option>
                        <option value="TV Show">TV Show</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Genre</label>
                    <input type="text" name="genre" required>
                </div>
                <div class="form-group">
                    <label>Release Year</label>
                    <input type="number" name="release_year" required>
                </div>
                <div class="form-group">
                    <label>Rating (Out of 10)</label>
                    <input type="number" step="0.1" max="10" name="rating" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Trailer Link (YouTube URL)</label>
                    <input type="url" name="trailer_link">
                </div>
                <div class="form-group">
                    <label>Available On (e.g. Netflix, Hulu)</label>
                    <input type="text" name="available_on" placeholder="Netflix, Prime Video, etc.">
                </div>
                <div class="form-group">
                    <label>Movie Poster Image</label>
                    <input type="file" name="poster" accept="image/*">
                </div>
                <button type="submit" class="btn">Add Movie</button>
            </form>
        </div>
    </div>
</body>
</html>
