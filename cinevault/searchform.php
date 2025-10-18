<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineVault - Movie Search</title>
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
    <div class="search-form">
        <form action="search_movie.php" method="post">
            <input type="text" name="movie_name" placeholder="Enter movie name..." required>
            <button type="submit">Search</button>
        </form>
    </div>
    
    <div class="results">
        <?php
        if (isset($_GET['result'])) {
            echo urldecode($_GET['result']);
        }
        ?>
    </div>
</body>
</html>