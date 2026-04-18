<?php
include '../db_connect.php';

// 1. Remove existing Japanese content
$conn->query("DELETE FROM content WHERE language = 'Japanese'");

$new_japanese = [
    ['Neon Genesis Evangelion', 'tvshow', 'Anime', 1995, 'A teenage boy is recruited by his father to pilot a giant bio-machine mecha to combat monstrous beings known as Angels.', 'evangelion.jpg', 'https://www.netflix.com', 8.5, 'Japanese'],
    ['Konosuba', 'tvshow', 'Anime', 2016, 'After a humiliating and pathetic death, a boy is sent to a fantasy world with a goddess.', 'konosuba.jpg', 'https://www.crunchyroll.com', 8.1, 'Japanese'],
    ['Psycho-Pass', 'tvshow', 'Anime', 2012, 'In a futuristic world, the latent criminality of citizens is measured by the Sibyl System.', 'psychopass.jpg', 'https://www.netflix.com', 8.2, 'Japanese'],
    ['Noragami', 'tvshow', 'Anime', 2014, 'A minor god who dreams of having millions of worshippers meets a girl who becomes a half-phantom.', 'noragami.jpg', 'https://www.hulu.com', 7.9, 'Japanese'],
    ['Hyouka', 'tvshow', 'Anime', 2012, 'A high school student joining the Classic Literature Club gets involved in various mysteries.', 'hyouka.jpg', 'https://www.crunchyroll.com', 7.8, 'Japanese'],
];

$stmt = $conn->prepare("INSERT INTO content (title, type, category, release_year, description, poster_url, external_link, rating, language) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$count = 0;
foreach ($new_japanese as $item) {
    $stmt->bind_param("sssisssds", $item[0], $item[1], $item[2], $item[3], $item[4], $item[5], $item[6], $item[7], $item[8]);
    if ($stmt->execute()) {
        $count++;
    }
}

echo "Successfully updated Japanese content. Removed old ones and added $count new titles.";
?>
