<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include 'db_connect.php';


$message = '';
$movie = null;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM movies WHERE id=$id");
    if ($result->num_rows > 0) {
        $movie = $result->fetch_assoc();
    } else {
        die("Movie not found.");
    }
} else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $release_year = (int)$_POST['release_year'];
    $rating = (float)$_POST['rating'];
    $description = $conn->real_escape_string($_POST['description']);
    $type = $conn->real_escape_string($_POST['type']);
    $trailer_link = $conn->real_escape_string($_POST['trailer_link']);
    $available_on = $conn->real_escape_string($_POST['available_on'] ?? '');
    
    // Check if a new file is uploaded
    $poster_query = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['poster']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . $filename;
            $destination = "uploads/" . $new_filename;
            
            if (move_uploaded_file($_FILES['poster']['tmp_name'], $destination)) {
                $poster_query = ", poster='$new_filename'";
            } else {
                $message = "<div class='alert'>Failed to upload new image.</div>";
            }
        } else {
            $message = "<div class='alert'>Invalid image format.</div>";
        }
    }

    if (empty($message)) {
        $sql = "UPDATE movies SET 
                title='$title', genre='$genre', release_year=$release_year, 
                rating=$rating, description='$description', type='$type', 
                trailer_link='$trailer_link', available_on='$available_on' $poster_query 
                WHERE id=$id";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            $message = "<div class='alert'>Error: " . $conn->error . "</div>";
            // Fetch again to show form
            $result = $conn->query("SELECT * FROM movies WHERE id=$id");
            $movie = $result->fetch_assoc();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie - cineMA</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="nav-links">
            <a href="index.php">cineMA</a>
            <a href="add_movie.php">Add Movie/Show</a>
        </div>

    </div>

    <div class="container">
        <div class="form-container">
            <h2>Edit Movie or TV Show</h2>
            <?php echo $message; ?>
            <?php if ($movie): ?>
            <form action="edit_movie.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" required>
                        <option value="Movie" <?php if($movie['type'] == 'Movie') echo 'selected'; ?>>Movie</option>
                        <option value="TV Show" <?php if($movie['type'] == 'TV Show') echo 'selected'; ?>>TV Show</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Genre</label>
                    <input type="text" name="genre" value="<?php echo htmlspecialchars($movie['genre']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Release Year</label>
                    <input type="number" name="release_year" value="<?php echo $movie['release_year']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Rating (Out of 10)</label>
                    <input type="number" step="0.1" max="10" name="rating" value="<?php echo $movie['rating']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required><?php echo htmlspecialchars($movie['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Trailer Link (YouTube URL)</label>
                    <input type="url" name="trailer_link" value="<?php echo htmlspecialchars($movie['trailer_link']); ?>">
                </div>
                <div class="form-group">
                    <label>Available On (e.g. Netflix, Hulu)</label>
                    <input type="text" name="available_on" value="<?php echo htmlspecialchars($movie['available_on'] ?? ''); ?>" placeholder="Netflix, Prime Video, etc.">
                </div>
                <div class="form-group">
                    <label>Movie Poster Image (Leave blank to keep current)</label>
                    <?php if(!empty($movie['poster'])): ?>
                        <br><img src="uploads/<?php echo $movie['poster']; ?>" alt="Current Poster" style="width: 100px; margin-bottom: 10px;">
                    <?php endif; ?>
                    <input type="file" name="poster" accept="image/*">
                </div>
                <button type="submit" class="btn btn-warning">Update Movie</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
