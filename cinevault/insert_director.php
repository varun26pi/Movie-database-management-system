<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Director - CineVault</title>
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
            <h2>Insert New Director</h2>
            
            <form action="process_insert_director.php" method="post">
                <div class="form-group">
                    <label for="d_name">Director Name:</label>
                    <input type="text" name="d_name" id="d_name" required>
                </div>
                
                <div class="form-group">
                    <label for="tier">Tier (1-3):</label>
                    <input type="number" name="tier" id="tier" min="1" max="3" required>
                </div>
                
                <button type="submit">Add Director</button>
            </form>
            
            <p><a href="insert.php">Back to Insert Menu</a></p>
        </div>
    </div>
</body>
</html>