<?php
include 'db_connect.php';
include 'includes/header.php';

// Fetch Trending Movies (limiting to 4 for dashboard)
$trending_movies = $conn->query("SELECT * FROM content WHERE type='movie' ORDER BY id DESC LIMIT 4");

// Fetch Popular TV Shows (limiting to 4 for dashboard)
$popular_shows = $conn->query("SELECT * FROM content WHERE type='tvshow' ORDER BY id DESC LIMIT 4");
?>

<div class="container">
    <div class="welcome-hero">
        <h1>Welcome to <span>cineMA</span></h1>
        <p>Your ultimate Movie & TV Show Management System</p>
    </div>

    <!-- Trending Movies -->
    <div class="section-title">
        <h2>Trending Movies</h2>
        <a href="movies.php" style="font-size: 0.9rem; color: var(--accent);">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="content-grid">
        <?php while($row = $trending_movies->fetch_assoc()): 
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

    <!-- Popular TV Shows -->
    <div class="section-title">
        <h2>Popular TV Shows</h2>
        <a href="tvshows.php" style="font-size: 0.9rem; color: var(--accent);">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="content-grid">
        <?php while($row = $popular_shows->fetch_assoc()): 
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
</div>

<?php include 'includes/footer.php'; ?>
