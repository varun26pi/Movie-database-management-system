<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Language - CineVault</title>
    <link rel="stylesheet" href="style.css">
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
            <li><a href="alldata.php">all the data</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="card">
            <h2>Add Language to Movie</h2>
            
            <form action="process_insert_language.php" method="post">
                <div class="form-group">
                    <label for="movie_id">Movie:</label>
                    <select name="movie_id" id="movie_id" required>
                        <?php
                        $sql = "SELECT movie_id, movie_name FROM MOVIES";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['movie_id']}'>{$row['movie_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="language">Language:</label>
                    <input type="text" name="language" id="language" required>
                </div>
                
                <button type="submit">Add Language</button>
            </form>
            
            <p><a href="insert.php">Back to Insert Menu</a></p>
        </div>
    </div>
</body>
</html>