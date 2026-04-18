<?php
include 'db_connect.php';
include 'includes/header.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';
$query = "SELECT * FROM content WHERE type='tvshow'";

if ($category) {
    $safe_category = $conn->real_escape_string($category);
    $query .= " AND category='$safe_category'";
}

$query .= " ORDER BY id DESC";
$result = $conn->query($query);
?>

<div class="container">
    <div class="section-title">
        <h2>
            <?php echo $category ? "TV Shows: " . htmlspecialchars($category) : "All TV Shows"; ?>
        </h2>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="content-grid">
            <?php while($row = $result->fetch_assoc()): 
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
        <div style="text-align: center; padding: 100px; color: var(--text-secondary);">
            <i class="fas fa-tv fa-3x" style="margin-bottom: 20px; opacity: 0.3;"></i>
            <p>No TV shows found in this category.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
