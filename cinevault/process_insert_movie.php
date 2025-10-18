<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $movie_name = $conn->real_escape_string($_POST['movie_name']);
    $director_id = intval($_POST['director_id']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $length = intval($_POST['length']);
    $rating = floatval($_POST['rating']);
    $release_date = $conn->real_escape_string($_POST['release_date']);
    
    $sql = "INSERT INTO MOVIES (movie_name, director_id, genre, length, rating, release_date) 
            VALUES ('$movie_name', $director_id, '$genre', $length, $rating, '$release_date')";
    
    if ($conn->query($sql)){
        header("Location: insert.php?status=success");
    } else {
        header("Location: insert.php?status=error&message=" . urlencode($conn->error));
    }
} else {
    header("Location: insert.php");
}

$conn->close();
?>