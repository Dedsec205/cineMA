<?php
include '../db_connect.php';
$res = $conn->query("SELECT id, username, email, role, password FROM users");
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | User: " . $row['username'] . " | Role: " . $row['role'] . " | Pass Hash: " . substr($row['password'], 0, 10) . "...\n";
}
?>
