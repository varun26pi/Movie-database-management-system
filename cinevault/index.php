<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CineVault - Movie Database Dashboard</title>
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
            <h2>Welcome to CineVault</h2>
            <p>Manage your movie database with this comprehensive dashboard. You can:</p>
            <ul>
                <li>Add new directors, actors, movies, and production details</li>
                <li>View comprehensive reports and analytics</li>
                <li>Search for specific movie information</li>
                <li>Track box office collections and rights information</li>
            </ul>
            
            <h3>Database Statistics</h3>
            <div class="stats">
                <?php
                // Get counts from database
                $tables = ['DIRECTOR', 'ACTOR', 'MOVIES', 'PRODUCTION', 'BOX_OFFICE'];
                foreach ($tables as $table) {
                    $sql = "SELECT COUNT(*) as count FROM $table";
                    $result = $conn->query($sql);
                    if ($result) {
                        $row = $result->fetch_assoc();
                        echo "<p><strong>$table:</strong> " . $row['count'] . " records</p>";
                    }
                }
                ?>
            </div>
        </div>
        
        <div class="card">
            <h2>Recent Additions</h2>
            <table>
                <tr>
                    <th>Movie</th>
                    <th>Director</th>
                    <th>Release Date</th>
                    <th>Rating</th>
                </tr>
                <?php
                $sql = "SELECT m.movie_name, d.d_name, m.release_date, m.rating 
                        FROM MOVIES m 
                        JOIN DIRECTOR d ON m.director_id = d.director_id 
                        ORDER BY m.release_date DESC LIMIT 5";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row['movie_name'] . "</td>
                                <td>" . $row['d_name'] . "</td>
                                <td>" . $row['release_date'] . "</td>
                                <td>" . $row['rating'] . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No movies found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>