<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Production - CineVault</title>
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
            <h2>Insert New Production</h2>
            
            <form action="process_insert_production.php" method="post">
                <div class="form-group">
                    <label for="producer_id">Producer ID:</label>
                    <input type="number" name="producer_id" id="producer_id" required>
                </div>
                
                <div class="form-group">
                    <label for="producer">Producer Name:</label>
                    <input type="text" name="producer" id="producer" required>
                </div>
                
                <div class="form-group">
                    <label for="production_company">Production Company:</label>
                    <input type="text" name="production_company" id="production_company" required>
                </div>
                
                <button type="submit">Add Production</button>
            </form>
            
            <p><a href="insert.php">Back to Insert Menu</a></p>
        </div>
    </div>
</body>
</html>