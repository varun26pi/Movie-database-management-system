<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producer_id = intval($_POST['producer_id']);
    $producer = $conn->real_escape_string($_POST['producer']);
    $production_company = $conn->real_escape_string($_POST['production_company']);
    
    $sql = "INSERT INTO PRODUCTION (producer_id, producer, production_company) 
            VALUES ($producer_id, '$producer', '$production_company')";
    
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