<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $a_name = $conn->real_escape_string($_POST['a_name']);
    $dob = $conn->real_escape_string($_POST['dob']);
    $tier = intval($_POST['tier']);
    
    $sql = "INSERT INTO ACTOR (a_name, dob, tier) VALUES ('$a_name', '$dob', $tier)";
    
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