<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $table = $_POST['table'];
    
    // Redirect to specific form based on table selection
    switch ($table) {
        case 'DIRECTOR':
            header("Location: insert_director.php");
            break;
        case 'ACTOR':
            header("Location: insert_actor.php");
            break;
        case 'MOVIES':
            header("Location: insert_movie.php");
            break;
        case 'PRODUCTION':
            header("Location: insert_production.php");
            break;
        case 'BOX_OFFICE':
            header("Location: insert_boxoffice.php");
            break;
        case 'languages':
            header("Location: insert_language.php");
            break;
        case 'ACTS_IN':
            header("Location: insert_actsin.php");
            break;
        case 'PRODUCES':
            header("Location: insert_produces.php");
            break;
        default:
            header("Location: insert.php?status=error&message=Invalid+table+selection");
            break;
    }
    exit();
} else {
    header("Location: insert.php");
    exit();
}
?>