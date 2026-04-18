<?php
include 'db_connect.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $conn->real_escape_string($_GET['id']);
$result = $conn->query("SELECT * FROM content WHERE id='$id'");

if ($result->num_rows == 0) {
    echo "<div class='container' style='text-align:center; padding: 100px;'><h1>Content not found</h1><a href='index.php'>Go back home</a></div>";
    include 'includes/footer.php';
    exit();
}

$row = $result->fetch_assoc();
?>

<div class="container">
    <div class="details-wrapper">
        <div class="left-col">
            <?php 
                $poster = getPosterUrl($row['poster_url']);
            ?>
            <img src="<?php echo $poster; ?>" alt="<?php echo $row['title']; ?>" class="details-poster">
        </div>
        <div class="details-info">
            <h1><?php echo $row['title']; ?></h1>
            <div class="details-meta">
                <span class="badge"><?php echo strtoupper($row['type']); ?></span>
                <span style="color: var(--accent);"><?php echo $row['category']; ?></span>
                <span class="rating-badge"><i class="fas fa-star" style="color: var(--accent);"></i> <?php echo $row['rating']; ?>/10</span>
                <span><?php echo $row['release_year']; ?></span>
                <span class="lang-label">Language: <?php echo $row['language']; ?></span>
            </div>
            
            <div class="description">
                <p><?php echo nl2br($row['description']); ?></p>
            </div>

            <?php if (!empty($row['external_link'])): ?>
                <a href="<?php echo htmlspecialchars($row['external_link']); ?>" target="_blank" class="btn-watch">
                    <i class="fas fa-play" style="margin-right: 10px;"></i> Watch Now
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
