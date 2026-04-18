<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Get the image file to delete from server
    $result = $conn->query("SELECT poster FROM movies WHERE id=$id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!empty($row['poster']) && file_exists("uploads/" . $row['poster'])) {
            unlink("uploads/" . $row['poster']);
        }
    }

    // Delete record
    $sql = "DELETE FROM movies WHERE id=$id";
    $conn->query($sql);
}

header("Location: index.php");
exit();
?>
