<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $movie_id = intval($_POST['movie_id']);
    $verdict = $conn->real_escape_string($_POST['verdict']);
    $gross = floatval($_POST['gross']);
    $share = floatval($_POST['share']);
    $regional_collection = floatval($_POST['regional_collection']);
    $international_collection = floatval($_POST['international_collection']);
    
    $sql = "INSERT INTO BOX_OFFICE (movie_id, verdict, gross, share, regional_collection, international_collection) 
            VALUES ($movie_id, '$verdict', $gross, $share, $regional_collection, $international_collection)";
    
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