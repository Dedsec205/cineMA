<?php
include 'db_connect.php';
include 'includes/header.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';
$query = "SELECT * FROM content WHERE title LIKE ? OR category LIKE ? ORDER BY id DESC";
$stmt = $conn->prepare($query);
$searchTerm = "%$q%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container">
    <div class="section-title">
        <h2>Search Results for: "<?php echo htmlspecialchars($q); ?>"</h2>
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
            <i class="fas fa-search fa-3x" style="margin-bottom: 20px; opacity: 0.3;"></i>
            <p>No results found for "<?php echo htmlspecialchars($q); ?>".</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
