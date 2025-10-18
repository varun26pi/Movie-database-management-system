<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query = $_POST['query'];
    $result_html = '';
    
    switch ($query) {
        case 'movies_genres_ratings':
            $sql = "SELECT movie_name, genre, rating FROM MOVIES";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Movie</th><th>Genre</th><th>Rating</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['movie_name'] . '</td><td>' . $row['genre'] . '</td><td>' . $row['rating'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No movies found</p>';
            }
            break;
            
        case 'actors_born_after_1985':
            $sql = "SELECT a_name FROM ACTOR WHERE dob > '1985-12-31'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Actor Name</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['a_name'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No actors born after 1985 found</p>';
            }
            break;
            
        case 'rajamouli_movies':
            $sql = "SELECT movie_name FROM MOVIES WHERE director_id=1";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Movie</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['movie_name'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No movies directed by S.S Rajamouli found</p>';
            }
            break;
            
        case 'movies_with_directors':
            $sql = "SELECT m.movie_name, d.d_name, m.release_date FROM MOVIES m JOIN DIRECTOR d ON m.director_id=d.director_id";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Movie</th><th>Director</th><th>Release Date</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['movie_name'] . '</td><td>' . $row['d_name'] . '</td><td>' . $row['release_date'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No movies found</p>';
            }
            break;
            
        case 'pushpa_actors':
            $sql = "SELECT a.a_name FROM ACTOR a 
                    JOIN ACTS_IN ai ON a.actor_id=ai.actor_id 
                    JOIN MOVIES m ON m.movie_id=ai.movie_id 
                    WHERE m.movie_name='Pushpa: The Rise'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Actor</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['a_name'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No actors found for Pushpa: The Rise</p>';
            }
            break;
            
        case 'avg_action_rating':
            $sql = "SELECT AVG(rating) as avg_rating FROM MOVIES WHERE genre='Action'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            $result_html = '<p>Average rating of Action movies: ' . round($row['avg_rating'], 2) . '</p>';
            break;
            
        case 'movies_per_director':
            $sql = "SELECT d.d_name, COUNT(m.movie_id) as movie_count 
                    FROM DIRECTOR d 
                    LEFT JOIN MOVIES m ON d.director_id=m.director_id 
                    GROUP BY d.d_name";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Director</th><th>Movie Count</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['d_name'] . '</td><td>' . $row['movie_count'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No directors found</p>';
            }
            break;
            
        case 'top_longest_movies':
            $sql = "SELECT movie_name, length FROM MOVIES ORDER BY length DESC LIMIT 3";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Movie</th><th>Length (minutes)</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['movie_name'] . '</td><td>' . $row['length'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No movies found</p>';
            }
            break;
            
        case 'high_grossing_movies':
            $sql = "SELECT m.movie_name, b.gross 
                    FROM MOVIES m 
                    JOIN BOX_OFFICE b ON m.movie_id = b.movie_id
                    WHERE b.gross > (SELECT AVG(gross) FROM BOX_OFFICE)";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Movie</th><th>Gross (crores)</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['movie_name'] . '</td><td>' . $row['gross'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No high grossing movies found</p>';
            }
            break;
            
        case 'actor_total_share':
            $sql = "SELECT a.a_name, SUM(b.share) AS total_share
                    FROM ACTOR a
                    JOIN ACTS_IN ai ON a.actor_id = ai.actor_id
                    JOIN BOX_OFFICE b ON ai.movie_id = b.movie_id
                    GROUP BY a.a_name";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Actor</th><th>Total Share (crores)</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['a_name'] . '</td><td>' . $row['total_share'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No actor share data found</p>';
            }
            break;
            
        case 'producer_director_count':
            $sql = "SELECT p.producer, COUNT(DISTINCT m.director_id) AS directors_count
                    FROM PRODUCTION p
                    JOIN PRODUCES pr ON p.producer_id = pr.producer_id
                    JOIN MOVIES m ON m.movie_id = pr.movie_id
                    GROUP BY p.producer
                    HAVING COUNT(DISTINCT m.director_id) > 1";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $result_html .= '<table><tr><th>Producer</th><th>Directors Worked With</th></tr>';
                while($row = $result->fetch_assoc()) {
                    $result_html .= '<tr><td>' . $row['producer'] . '</td><td>' . $row['directors_count'] . '</td></tr>';
                }
                $result_html .= '</table>';
            } else {
                $result_html = '<p>No producers found with multiple directors</p>';
            }
            break;
            
        default:
            $result_html = '<p>Invalid query selected</p>';
            break;
    }
    
    header("Location: retrieve.php?result=" . urlencode($result_html));
    exit();
} else {
    header("Location: retrieve.php");
    exit();
}
?>