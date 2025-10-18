<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $movie_name = trim($_POST['movie_name']);
    $result_html = '';

    if (!empty($movie_name)) {
        // First, find matching movies (case-insensitive)
        $sql_movies = "SELECT m.movie_id, m.movie_name, m.genre, m.length, m.rating, m.release_date, 
                               d.d_name as director
                        FROM MOVIES m
                        LEFT JOIN DIRECTOR d ON m.director_id = d.director_id
                        WHERE LOWER(m.movie_name) LIKE LOWER(?)";
        
        $stmt = $conn->prepare($sql_movies);
        $search_term = "%$movie_name%";
        $stmt->bind_param("s", $search_term);
        $stmt->execute();
        $movies_result = $stmt->get_result();

        if ($movies_result->num_rows > 0) {
            $result_html .= '<h2>Movie Information</h2>';
            
            while ($movie = $movies_result->fetch_assoc()) {
                $movie_id = $movie['movie_id'];
                
                // Get actors for this movie
                $sql_actors = "SELECT a.a_name 
                              FROM ACTOR a
                              JOIN ACTS_IN ai ON a.actor_id = ai.actor_id
                              WHERE ai.movie_id = ?";
                $stmt_actors = $conn->prepare($sql_actors);
                $stmt_actors->bind_param("i", $movie_id);
                $stmt_actors->execute();
                $actors_result = $stmt_actors->get_result();
                $actors = [];
                while ($actor = $actors_result->fetch_assoc()) {
                    $actors[] = $actor['a_name'];
                }
                $stmt_actors->close();
                
                // Get production info
                $sql_production = "SELECT p.producer, p.production_company
                                  FROM PRODUCTION p
                                  JOIN PRODUCES pr ON p.producer_id = pr.producer_id
                                  WHERE pr.movie_id = ?";
                $stmt_prod = $conn->prepare($sql_production);
                $stmt_prod->bind_param("i", $movie_id);
                $stmt_prod->execute();
                $production = $stmt_prod->get_result()->fetch_assoc();
                $stmt_prod->close();
                
                // Get box office info
                $sql_box = "SELECT gross, verdict 
                            FROM BOX_OFFICE 
                            WHERE movie_id = ?";
                $stmt_box = $conn->prepare($sql_box);
                $stmt_box->bind_param("i", $movie_id);
                $stmt_box->execute();
                $box_office = $stmt_box->get_result()->fetch_assoc();
                $stmt_box->close();
                
                // Get rights info
                $sql_rights = "SELECT OTT_rights, music_rights, satellite_rights
                               FROM RIGHTS
                               WHERE movie_id = ?";
                $stmt_rights = $conn->prepare($sql_rights);
                $stmt_rights->bind_param("i", $movie_id);
                $stmt_rights->execute();
                $rights = $stmt_rights->get_result()->fetch_assoc();
                $stmt_rights->close();
                
                // Get languages
                $sql_lang = "SELECT GROUP_CONCAT(language SEPARATOR ', ') as languages
                             FROM languages
                             WHERE movie_id = ?";
                $stmt_lang = $conn->prepare($sql_lang);
                $stmt_lang->bind_param("i", $movie_id);
                $stmt_lang->execute();
                $lang_result = $stmt_lang->get_result();
                $languages = $lang_result->fetch_assoc()['languages'];
                $stmt_lang->close();
                
                // Display all information
                $result_html .= '<table>';
                $result_html .= '<tr><th>Title</th><td>' . htmlspecialchars($movie['movie_name']) . '</td></tr>';
                $result_html .= '<tr><th>Director</th><td>' . htmlspecialchars($movie['director']) . '</td></tr>';
                $result_html .= '<tr><th>Genre</th><td>' . htmlspecialchars($movie['genre']) . '</td></tr>';
                $result_html .= '<tr><th>Release Date</th><td>' . htmlspecialchars($movie['release_date']) . '</td></tr>';
                $result_html .= '<tr><th>Length (min)</th><td>' . htmlspecialchars($movie['length']) . '</td></tr>';
                $result_html .= '<tr><th>Rating</th><td>' . htmlspecialchars($movie['rating']) . '</td></tr>';
                $result_html .= '<tr><th>Languages</th><td>' . htmlspecialchars($languages) . '</td></tr>';
                $result_html .= '<tr><th>Actors</th><td>' . htmlspecialchars(implode(', ', $actors)) . '</td></tr>';
                
                if ($production) {
                    $result_html .= '<tr><th>Producer</th><td>' . htmlspecialchars($production['producer']) . '</td></tr>';
                    $result_html .= '<tr><th>Production Company</th><td>' . htmlspecialchars($production['production_company']) . '</td></tr>';
                }
                
                if ($box_office) {
                    $result_html .= '<tr><th>Box Office Gross</th><td>' . htmlspecialchars($box_office['gross']) . ' crores</td></tr>';
                    $result_html .= '<tr><th>Verdict</th><td>' . htmlspecialchars($box_office['verdict']) . '</td></tr>';
                }
                
                if ($rights) {
                    $result_html .= '<tr><th>OTT Rights</th><td>' . htmlspecialchars($rights['OTT_rights']) . '</td></tr>';
                    $result_html .= '<tr><th>Music Rights</th><td>' . htmlspecialchars($rights['music_rights']) . '</td></tr>';
                    $result_html .= '<tr><th>Satellite Rights</th><td>' . htmlspecialchars($rights['satellite_rights']) . '</td></tr>';
                }
                
                $result_html .= '</table><br>';
            }
        } else {
            $result_html = '<p>No movies found matching "' . htmlspecialchars($movie_name) . '"</p>';
        }
        
        $stmt->close();
    } else {
        $result_html = '<p>Please enter a movie name to search</p>';
    }
    
    header("Location: searchform.php?result=" . urlencode($result_html));
    exit();
} else {
    header("Location: index.html");
    exit();
}
?>