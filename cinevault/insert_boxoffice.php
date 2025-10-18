<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Box Office Data - CineVault</title>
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
            <h2>Insert Box Office Data</h2>
            
            <form action="process_insert_boxoffice.php" method="post">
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
                    <label for="verdict">Verdict:</label>
                    <input type="text" name="verdict" id="verdict" required>
                </div>
                
                <div class="form-group">
                    <label for="gross">Gross (in crores):</label>
                    <input type="number" step="0.01" name="gross" id="gross" required>
                </div>
                
                <div class="form-group">
                    <label for="share">Share (in crores):</label>
                    <input type="number" step="0.01" name="share" id="share" required>
                </div>
                
                <div class="form-group">
                    <label for="regional_collection">Regional Collection (in crores):</label>
                    <input type="number" step="0.01" name="regional_collection" id="regional_collection" required>
                </div>
                
                <div class="form-group">
                    <label for="international_collection">International Collection (in crores):</label>
                    <input type="number" step="0.01" name="international_collection" id="international_collection" required>
                </div>
                
                <button type="submit">Add Box Office Data</button>
            </form>
            
            <p><a href="insert.php">Back to Insert Menu</a></p>
        </div>
    </div>
</body>
</html>