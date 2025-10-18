<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $movie_id = intval($_POST['movie_id']);
    $actor_id = intval($_POST['actor_id']);
    
    $sql = "INSERT INTO ACTS_IN (movie_id, actor_id) 
            VALUES ($movie_id, $actor_id)";
    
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