<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include '../db_connect.php';

$result = $conn->query("SELECT * FROM content ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - cineMA</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="nav">
        <a href="../index.php">View Website</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" style="float: right; color: #ff4b2b;"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>
    <nav class="navbar">
        <a href="../index.php" class="nav-logo">cine<span>MA</span></a>
        <ul class="nav-links">
            <li><a href="dashboard.php" style="color: var(--accent);">Dashboard</a></li>
            <li><a href="add.php">Add Content</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out (<?php echo $_SESSION['username']; ?>)</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="section-title">
            <h2>Management Dashboard</h2>
            <a href="add.php" class="btn-primary" style="padding: 8px 20px; width: auto; font-size: 0.9rem;">+ Add New Content</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Poster</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): 
                    $poster = (!empty($row['poster_url'])) ? "../uploads/" . $row['poster_url'] : "https://via.placeholder.com/50x75?text=NA";
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><img src="<?php echo $poster; ?>" alt="" style="width:50px; height:75px; object-fit:cover; border-radius:4px;"></td>
                    <td><strong><?php echo $row['title']; ?></strong></td>
                    <td><?php echo strtoupper($row['type']); ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['release_year']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this?')"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
