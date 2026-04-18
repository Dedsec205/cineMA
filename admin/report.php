<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include '../db_connect.php';

// Statistics
$total_movies = $conn->query("SELECT COUNT(*) as count FROM content WHERE type='movie'")->fetch_assoc()['count'];
$total_tvshows = $conn->query("SELECT COUNT(*) as count FROM content WHERE type='tvshow'")->fetch_assoc()['count'];

$category_stats = $conn->query("SELECT category, COUNT(*) as count FROM content GROUP BY category");
$type_stats = $conn->query("SELECT type, COUNT(*) as count FROM content GROUP BY type");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Report - cineMA Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .stat-card h3 { color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 10px; text-transform: uppercase; }
        .stat-card .value { font-size: 2.5rem; font-weight: 800; color: var(--accent); }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="../index.php" class="nav-logo">cine<span>MA</span></a>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="report.php" style="color: var(--accent);">Reports</a></li>
            <li><a href="logout.php" style="color: #ff4b2b;"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="section-title">
            <h2>System Analytics & Reports</h2>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Movies</h3>
                <div class="value"><?php echo $total_movies; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total TV Shows</h3>
                <div class="value"><?php echo $total_tvshows; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Categories</h3>
                <div class="value"><?php echo $category_stats->num_rows; ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div>
                <h3>Content by Category</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $category_stats->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['category']; ?></td>
                            <td><?php echo $row['count']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div>
                <h3>Content by Type</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $type_stats->data_seek(0);
                        while($row = $type_stats->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo strtoupper($row['type']); ?></td>
                            <td><?php echo $row['count']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top: 40px; text-align: center;">
            <button onclick="window.print()" class="btn-primary" style="width: auto; padding: 10px 30px;">
                <i class="fas fa-print"></i> Print Academic Report
            </button>
        </div>
    </div>
</body>
</html>
