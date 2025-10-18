<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Data - CineVault</title>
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
            <h2>Insert New Data</h2>
            
            <form action="process_insert.php" method="post">
                <div class="form-group">
                    <label for="table">Select Table:</label>
                    <select name="table" id="table" required>
                        <option value="">-- Select Table --</option>
                        <option value="DIRECTOR">Director</option>
                        <option value="ACTOR">Actor</option>
                        <option value="MOVIES">Movie</option>
                        <option value="PRODUCTION">Production</option>
                        <option value="BOX_OFFICE">Box Office</option>
                        <option value="languages">Languages</option>
                        <option value="ACTS_IN">Actor-Movie Relationship</option>
                        <option value="PRODUCES">Producer-Movie Relationship</option>
                    </select>
                </div>
                
                <button type="submit">Continue</button>
            </form>
            
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<div class="alert alert-success">Data inserted successfully!</div>';
                } elseif ($_GET['status'] == 'error') {
                    echo '<div class="alert alert-error">Error inserting data: ' . htmlspecialchars($_GET['message']) . '</div>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>