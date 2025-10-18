<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Movie - CineVault</title>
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
            <h2>Insert New Movie</h2>
            
            <form action="process_insert_movie.php" method="post">
                <div class="form-group">
                    <label for="movie_name">Movie Name:</label>
                    <input type="text" name="movie_name" id="movie_name" required>
                </div>
                
                <div class="form-group">
                    <label for="director_id">Director:</label>
                    <select name="director_id" id="director_id" required>
                        <?php
                        $sql = "SELECT director_id, d_name FROM DIRECTOR";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['director_id']}'>{$row['d_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="genre">Genre:</label>
                    <input type="text" name="genre" id="genre">
                </div>
                
                <div class="form-group">
                    <label for="length">Length (minutes):</label>
                    <input type="number" name="length" id="length">
                </div>
                
                <div class="form-group">
                    <label for="rating">Rating (0-10):</label>
                    <input type="number" step="0.1" min="0" max="10" name="rating" id="rating">
                </div>
                
                <div class="form-group">
                    <label for="release_date">Release Date:</label>
                    <input type="date" name="release_date" id="release_date">
                </div>
                
                <button type="submit">Add Movie</button>
            </form>
            
            <p><a href="insert.php">Back to Insert Menu</a></p>
        </div>
    </div>
</body>
</html>