<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CineVault - All Movie Data</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
       
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .data-table tr:hover {
            background-color: #f1f1f1;
        }
        .data-container {
            overflow-x: auto;
            max-height: 80vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <header>
        <h1>CineVault Movie Database - All Data</h1>
    </header>
    
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="insert.php">Insert Data</a></li>
            <li><a href="retrieve.php">Retrieve Data</a></li>
            <li><a href="searchform.php">Search Movie</a></li>
            <li><a class="active" href="alldata.php">All the Data</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="card">
            <h2>Complete Movie Database</h2>
            <p>This view shows all available movie information in one comprehensive table.</p>
            
            <div class="data-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <?php
                            // First get column names
                            $result = $conn->query("SHOW COLUMNS FROM Movie_Full_Info_View");
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<th>" . $row['Field'] . "</th>";
                                }
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Now get the actual data
                        $sql = "SELECT * FROM Movie_Full_Info_View";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                foreach($row as $value) {
                                    echo "<td>" . ($value !== null ? htmlspecialchars($value) : 'NULL') . "</td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='20'>No data found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <?php
            // Add pagination if you have a lot of data
            $items_per_page = 50;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $items_per_page;
            
            $count_sql = "SELECT COUNT(*) as total FROM Movie_Full_Info_View";
            $count_result = $conn->query($count_sql);
            $total_rows = $count_result->fetch_assoc()['total'];
            $total_pages = ceil($total_rows / $items_per_page);
            
            if ($total_pages > 1) {
                echo '<div class="pagination">';
                if ($page > 1) {
                    echo '<a href="alldata.php?page='.($page-1).'">Previous</a> ';
                }
                
                for ($i = 1; $i <= $total_pages; $i++) {
                    if ($i == $page) {
                        echo '<span class="current">'.$i.'</span> ';
                    } else {
                        echo '<a href="alldata.php?page='.$i.'">'.$i.'</a> ';
                    }
                }
                
                if ($page < $total_pages) {
                    echo '<a href="alldata.php?page='.($page+1).'">Next</a>';
                }
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>