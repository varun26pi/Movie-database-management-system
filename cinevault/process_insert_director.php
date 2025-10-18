<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $d_name = $conn->real_escape_string($_POST['d_name']);
    $tier = intval($_POST['tier']);
    
    $sql = "INSERT INTO DIRECTOR (d_name, tier) VALUES ('$d_name', $tier)";
    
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