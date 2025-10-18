<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrieve Data - CineVault</title>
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
            <h2>Retrieve Data</h2>
            
            <form action="process_retrieve.php" method="post">
                <div class="form-group">
                    <label for="query">Select Query:</label>
                    <select name="query" id="query" required>
                        <option value="">-- Select Query --</option>
                        <option value="movies_genres_ratings">List all movies with genres and ratings</option>
                        <option value="actors_born_after_1985">Actors born after 1985</option>
                        <option value="rajamouli_movies">Movies directed by S.S Rajamouli</option>
                        <option value="movies_with_directors">Movies with director names and release dates</option>
                        <option value="pushpa_actors">Actors in Pushpa: The Rise</option>
                        <option value="avg_action_rating">Average rating of Action movies</option>
                        <option value="movies_per_director">Movies count per director</option>
                        <option value="top_longest_movies">Top 3 longest movies</option>
                        <option value="high_grossing_movies">High grossing movies (above average)</option>
                        <option value="actor_total_share">Actors with their total box office share</option>
                        <option value="producer_director_count">Producers who worked with multiple directors</option>
                    </select>
                </div>
                
                <button type="submit">Run Query</button>
            </form>
            
            <?php
            if (isset($_GET['result'])) {
                echo '<div class="result-container">';
                echo '<h3>Query Results</h3>';
                echo htmlspecialchars_decode($_GET['result']);
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>