<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producer_id = $_POST['producer_id'] ?? '';
    $movie_id = $_POST['movie_id'] ?? '';
    
    // Validate inputs
    if (empty($producer_id) || empty($movie_id)) {
        header("Location: insert_produces.php?status=error&message=Both+producer+and+movie+must+be+selected");
        exit();
    }
    
    // Check if producer exists
    $check_producer = $conn->prepare("SELECT producer_id FROM PRODUCTION WHERE producer_id = ?");
    $check_producer->bind_param("i", $producer_id);
    $check_producer->execute();
    $check_producer->store_result();
    
    if ($check_producer->num_rows == 0) {
        header("Location: insert_produces.php?status=error&message=Selected+producer+does+not+exist");
        exit();
    }
    
    // Check if movie exists
    $check_movie = $conn->prepare("SELECT movie_id FROM MOVIES WHERE movie_id = ?");
    $check_movie->bind_param("i", $movie_id);
    $check_movie->execute();
    $check_movie->store_result();
    
    if ($check_movie->num_rows == 0) {
        header("Location: insert_produces.php?status=error&message=Selected+movie+does+not+exist");
        exit();
    }
    
    // Check if relationship already exists
    $check_exists = $conn->prepare("SELECT producer_id FROM PRODUCES WHERE producer_id = ? AND movie_id = ?");
    $check_exists->bind_param("ii", $producer_id, $movie_id);
    $check_exists->execute();
    $check_exists->store_result();
    
    if ($check_exists->num_rows > 0) {
        header("Location: insert_produces.php?status=error&message=This+relationship+already+exists");
        exit();
    }
    
    // Insert the new relationship
    $stmt = $conn->prepare("INSERT INTO PRODUCES (producer_id, movie_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $producer_id, $movie_id);
    
    if ($stmt->execute()) {
        header("Location: insert_produces.php?status=success");
    } else {
        header("Location: insert_produces.php?status=error&message=" . urlencode($conn->error));
    }
} else {
    header("Location: insert_produces.php");
}
exit();
?>