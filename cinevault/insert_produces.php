<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Producer-Movie Relationship - CineVault</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <header>
        <h1>CineVault Movie Database</h1>
    </header>
    
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="insert.php">Insert Data</a></li>
            <li><a href="retrieve.php">Retrieve Data</a></li>
            <li><a href="searchform.php">Search Movie</a></li>
            <li><a href="alldata.php">All the Data</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="form-container">
            <h2>Add Producer-Movie Relationship</h2>
            
            <form action="process_insert_produces.php" method="post">
                <div class="form-group">
                    <label for="producer_id">Producer:</label>
                    <select name="producer_id" id="producer_id" required>
                        <option value="">-- Select Producer --</option>
                        <?php
                        $producers = $conn->query("SELECT producer_id, producer FROM PRODUCTION ORDER BY producer");
                        while ($row = $producers->fetch_assoc()) {
                            echo '<option value="' . $row['producer_id'] . '">' . htmlspecialchars($row['producer']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="movie_id">Movie:</label>
                    <select name="movie_id" id="movie_id" required>
                        <option value="">-- Select Movie --</option>
                        <?php
                        $movies = $conn->query("SELECT movie_id, movie_name FROM MOVIES ORDER BY movie_name");
                        while ($row = $movies->fetch_assoc()) {
                            echo '<option value="' . $row['movie_id'] . '">' . htmlspecialchars($row['movie_name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit" class="submit-btn">Add Relationship</button>
            </form>
            
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<div class="alert alert-success">Relationship added successfully!</div>';
                } elseif ($_GET['status'] == 'error') {
                    echo '<div class="alert alert-error">Error: ' . htmlspecialchars($_GET['message']) . '</div>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>