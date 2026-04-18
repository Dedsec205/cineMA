<?php
include '../db_connect.php';
$stmt = $conn->prepare("INSERT INTO content (title, type, category, release_year, description, poster_url, external_link, rating, language) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$title='Notting Hill'; $type='movie'; $cat='Romance'; $year=1999; $desc='The life of a simple bookshop owner changes...'; $poster='https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=600&h=900&fit=crop'; $link='https://www.netflix.com'; $rating=7.2; $lang='English';
$stmt->bind_param('sssisssds', $title, $type, $cat, $year, $desc, $poster, $link, $rating, $lang);
$stmt->execute();
?>
