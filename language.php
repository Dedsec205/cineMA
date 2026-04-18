<?php
include 'db_connect.php';
include 'includes/header.php';

$lang = isset($_GET['lang']) ? $_GET['lang'] : '';

if (!$lang) {
    header("Location: index.php");
    exit();
}

$safe_lang = $conn->real_escape_string($lang);

// Fetch Movies of this language
$movies = $conn->query("SELECT * FROM content WHERE type='movie' AND language='$safe_lang' ORDER BY id DESC");

// Fetch TV Shows of this language
$tvshows = $conn->query("SELECT * FROM content WHERE type='tvshow' AND language='$safe_lang' ORDER BY id DESC");

?>

<div class="container">
    <div class="section-title">
        <h2><?php echo htmlspecialchars($lang); ?> Language Content</h2>
    </div>

    <!-- Movies Section -->
    <div class="section-title" style="border-left: none; margin-top: 40px;">
        <h3>Movies</h3>
    </div>
    <?php if ($movies->num_rows > 0): ?>
        <div class="content-grid">
            <?php while($row = $movies->fetch_assoc()): 
                $poster = getPosterUrl($row['poster_url']);
            ?>
                <a href="details.php?id=<?php echo $row['id']; ?>" class="card">
                    <img src="<?php echo $poster; ?>" alt="<?php echo $row['title']; ?>" class="card-poster">
                    <div class="card-content">
                        <div class="card-title"><?php echo $row['title']; ?></div>
                        <div class="card-meta">
                            <span class="card-category"><?php echo $row['category']; ?></span>
                            <span><?php echo $row['release_year']; ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="padding: 20px; color: var(--text-secondary);">No movies found in <?php echo htmlspecialchars($lang); ?>.</div>
    <?php endif; ?>

    <!-- TV Shows Section -->
    <div class="section-title" style="border-left: none; margin-top: 60px;">
        <h3>TV Shows</h3>
    </div>
    <?php if ($tvshows->num_rows > 0): ?>
        <div class="content-grid">
            <?php while($row = $tvshows->fetch_assoc()): 
                $poster = getPosterUrl($row['poster_url']);
            ?>
                <a href="details.php?id=<?php echo $row['id']; ?>" class="card">
                    <img src="<?php echo $poster; ?>" alt="<?php echo $row['title']; ?>" class="card-poster">
                    <div class="card-content">
                        <div class="card-title"><?php echo $row['title']; ?></div>
                        <div class="card-meta">
                            <span class="card-category"><?php echo $row['category']; ?></span>
                            <span><?php echo $row['release_year']; ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="padding: 20px; color: var(--text-secondary);">No TV shows found in <?php echo htmlspecialchars($lang); ?>.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
