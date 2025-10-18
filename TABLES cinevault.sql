CREATE DATABASE CineVault;
USE CineVault;

/*TABLES IN MOVIE DATABASE*/
CREATE TABLE DIRECTOR(
director_id INT PRIMARY KEY NOT NULL auto_increment,
d_name VARCHAR(50) NOT NULL,
tier INT CHECK (tier BETWEEN 1 AND 3)
);

CREATE TABLE ACTOR(
actor_id INT PRIMARY KEY NOT NULL auto_increment,
a_name VARCHAR(50) NOT NULL,
dob DATE,
tier INT CHECK (tier BETWEEN 1 AND 3)
);

CREATE TABLE MOVIES(
movie_id INT PRIMARY KEY NOT NULL auto_increment,
director_id INT,
FOREIGN KEY (director_id) REFERENCES DIRECTOR(director_id),
movie_name VARCHAR(50) NOT NULL,
genre VARCHAR(50),
length INT,
rating FLOAT,
release_date DATE
);

CREATE TABLE languages(
movie_id INT,
FOREIGN KEY (movie_id) REFERENCES MOVIES(movie_id),
language VARCHAR(50),
PRIMARY KEY(movie_id,language)
);

CREATE TABLE PRODUCTION(
producer_id INT PRIMARY KEY,
producer VARCHAR(50),
production_company VARCHAR(50)
);

CREATE TABLE RIGHTS(
rights_id INT,
movie_id INT,
FOREIGN KEY (movie_id) REFERENCES MOVIES(movie_id),  
OTT_rights VARCHAR(50),
music_rights VARCHAR(50),
satellite_rights VARCHAR(50),
PRIMARY KEY(movie_id,rights_id)
);

CREATE TABLE BOX_OFFICE(
movie_id INT PRIMARY KEY,
FOREIGN KEY (movie_id) REFERENCES MOVIES(movie_id),
verdict VARCHAR(50),
gross INT,
share INT,
regional_collection INT,
international_collection INT
);

/*RELATIONSHIPS TABLES*/
CREATE TABLE ACTS_IN (
  movie_id INT,
  actor_id INT,
  FOREIGN KEY (movie_id) REFERENCES MOVIES(movie_id),
  FOREIGN KEY (actor_id) REFERENCES ACTOR(actor_id),
  PRIMARY KEY (movie_id, actor_id)
);

CREATE TABLE PRODUCES(
    producer_id INT,
    movie_id INT,
    PRIMARY KEY (producer_id, movie_id),
    FOREIGN KEY (producer_id) REFERENCES PRODUCTION(producer_id),
    FOREIGN KEY (movie_id) REFERENCES MOVIES(movie_id)
);

INSERT INTO DIRECTOR VALUES
(1,'S.S Rajamouli', 1),
(2,'Sukumar',1),
(3,'Anil Ravipuri',1),
(4,'Puri Jagannadh',1),
(5,'Koratala Siva',1),
(6,'Parasuram',2),
(7,'Trivikram Srinivas',1),
(8,'Sandeep Reddy Vanga',1),
(9,'Meher Ramesh',3),
(10,'Vamshi Paidipally',2);
SELECT *  FROM MOVIES;
INSERT INTO ACTOR VALUES
(1, 'Allu Arjun', '1982-04-08', 1),
(2, 'Prabhas', '1979-10-23', 1),
(3, 'Mahesh Babu', '1975-08-09', 1),
(4, 'Ram Charan', '1985-03-27', 1),
(5, 'Jr. NTR', '1983-05-20', 1),
(6, 'Vijay Deverakonda', '1989-05-09', 2),
(7, 'Nani', '1984-02-24', 2),
(8, 'Ravi Teja', '1968-01-26', 2),
(9, 'Adivi Sesh', '1985-12-17', 2),
(10, 'Naga Chaitanya', '1986-11-23', 2);

INSERT INTO MOVIES  VALUES
(1, 1, 'Baahubali: The Beginning', 'Action', 159, 8.2, '2015-07-10'),
(2, 1, 'Baahubali 2: The Conclusion', 'Action', 167, 8.7, '2017-04-28'),
(3, 2, 'Pushpa: The Rise', 'Action', 179, 8.0, '2021-12-17'),
(4, 7, 'Athadu', 'Action', 172, 8.2, '2005-08-10'),
(5, 7, 'Ala Vaikunthapurramuloo', 'Drama', 165, 7.3, '2020-01-12'),
(6, 5, 'Janatha Garage', 'Action', 162, 7.3, '2016-09-01'),
(7, 5, 'Bharat Ane Nenu', 'Drama', 173, 7.7, '2018-04-20'),
(8, 4, 'Pokiri', 'Action', 164, 8.0, '2006-04-28'),
(9, 1, 'RRR', 'Action', 182, 8.0, '2022-03-25'),
(10, 2, 'Arya', 'Romance', 151, 7.8, '2004-05-07');

-- all the figures considered in crores
INSERT INTO BOX_OFFICE VALUES
(1,'Blockbuster', 650, 350, 450, 200),
(2,'Industry Hit', 1800, 1000, 1200, 600),
(3,'Blockbuster', 360, 200, 270, 90),
(4,'Super Hit', 55, 30, 40, 15),
(5,'Hit', 280, 150, 180, 100),
(6,'Hit', 130, 75, 90, 40),
(7,'Hit', 230, 120, 150, 80),
(8,'Blockbuster', 66, 38, 50, 16),
(9,'Blockbuster', 1200, 650, 700, 500),
(10,'Super Hit', 30, 20, 25, 5);

INSERT INTO PRODUCTION VALUES
(1,'Shobu Yarlagadda', 'Arka Media Works'),
(2,'Naveen Yerneni', 'Mythri Movie Makers'),
(3,'G. Ramesh Babu', 'Sri Mahesh Babu Entertainments'),
(4,'Allu Aravind', 'Geetha Arts'),
(5,'D. V. V. Danayya', 'DVV Entertainments'),
(6,'Puri Jagannadh', 'Vaishno Academy'),
(7,'Dil Raju', 'Sri Venkateswara Creations');

INSERT INTO PRODUCES (producer_id, movie_id) VALUES
(1, 1),  -- Shobu Yarlagadda produced Baahubali 1
(1, 2),  -- Shobu Yarlagadda produced Baahubali 2
(2, 3),  -- Naveen Yerneni produced Pushpa
(2, 6),  -- Naveen Yerneni produced Janatha Garage
(3, 4),  -- G. Ramesh Babu produced Athadu
(4, 5),  -- Allu Aravind produced Ala Vaikunthapurramuloo
(5, 7),  -- D. V. V. Danayya produced Bharat Ane Nenu
(5, 9),  -- D. V. V. Danayya produced RRR
(6, 8),  -- Puri Jagannadh produced Pokiri
(7, 10); -- Dil Raju produced Arya

INSERT INTO languages (movie_id, language) VALUES
(1, 'Telugu'), (1, 'Tamil'), (1, 'Hindi'),(1, 'Malayalam'),(1, 'Kannada'),(1, 'Japanese'),(1, 'Russian'),
(2, 'Telugu'), (2, 'Tamil'), (2, 'Hindi'),(2, 'Malayalam'),(2, 'Kannada'),(2, 'Japanese'),(2, 'Russian'),
(3, 'Telugu'), (3, 'Kannada'), (3, 'Malayalam'),
(4, 'Telugu'),
(5, 'Telugu'), (5, 'Hindi'),
(6, 'Telugu'),
(7, 'Telugu'), (7, 'Hindi'),
(8, 'Telugu'),
(9, 'Telugu'), (9, 'Hindi'), (9, 'Kannada'),
(10, 'Telugu');

INSERT INTO ACTS_IN (movie_id, actor_id) VALUES
(1, 2),			-- Baahubali 1: Prabhas, Jr NTR (hypothetical)
(2, 2),         -- Baahubali 2: Prabhas, Ram Charan
(3, 1),         -- Pushpa: Allu Arjun
(4, 3),         -- Athadu: Mahesh Babu
(5, 1),         -- Ala Vaikunthapurramuloo: Allu Arjun
(6, 5),         -- Janatha Garage: Jr. NTR
(7, 3),         -- Bharat Ane Nenu: Mahesh Babu
(8, 3),         -- Pokiri: Mahesh Babu
(9, 4), (9, 5), -- RRR: Ram Charan, Jr. NTR
(10, 1);        -- Arya: Allu Arjun

INSERT INTO RIGHTS (rights_id, movie_id, OTT_rights, music_rights, satellite_rights) VALUES
(1, 1, 'Netflix', 'Lahari Music', 'Gemini TV'),
(2, 2, 'Netflix', 'T-Series', 'Star Maa'),
(3, 3, 'Amazon Prime', 'Aditya Music', 'ETV'),
(4, 4, 'Hotstar', 'Lahari Music', 'Gemini TV'),
(5, 5, 'Netflix', 'Thaman S', 'Zee Telugu'),
(6, 6, 'Hotstar', 'DSP', 'Gemini TV'),
(7, 7, 'Amazon Prime', 'Devi Sri Prasad', 'Zee Telugu'),
(8, 8, 'Hotstar', 'Mani Sharma', 'Zee Telugu'),
(9, 9, 'ZEE5', 'MM Keeravani', 'Star Maa'),
(10, 10, 'Hotstar', 'R.P. Patnaik', 'ETV');


-- List all the movies along with their genres and ratings.
SELECT movie_name,genre,rating FROM MOVIES;
-- Show the names of all actors born after the year 1985.
SELECT a_name FROM ACTOR WHERE dob>"1985-12-31";
-- Display all movies directed by S.S Rajamouli.
SELECT movie_name FROM MOVIES WHERE director_id=1;
-- List all movies along with their director names and release dates.
SELECT movie_name,release_date,d_name FROM MOVIES M JOIN DIRECTOR D ON M.director_id=D.director_id;
-- Show all actors who acted in the movie "Pushpa: The Rise".
SELECT A.a_name FROM ACTOR A
JOIN ACTS_IN AI ON A.actor_id=AI.actor_id
JOIN MOVIES M ON M.movie_id=AI.movie_id
WHERE movie_name="Pushpa: The Rise";
-- Find the average rating of movies in the Action genre.
SELECT avg(rating) AS avgrating FROM MOVIES WHERE genre="Action";
-- Count how many movies each director has made.
SELECT D.d_name,count(movie_name) FROM DIRECTOR D 
JOIN MOVIES M ON M.director_id=D.director_id
GROUP BY d_name;
-- Show the top 3 longest movies based on their length.
SELECT movie_name,length FROM MOVIES ORDER BY length DESC LIMIT 3;
-- List all movies that have a box office gross greater than the average gross of all movies.
SELECT movie_name, gross 
FROM MOVIES M 
JOIN BOX_OFFICE B ON M.movie_id = B.movie_id
WHERE B.gross > (SELECT AVG(gross) FROM BOX_OFFICE);
-- Find the total box office share collected by each actor.
SELECT A.a_name, SUM(B.share) AS total_share
FROM ACTOR A
JOIN ACTS_IN AI ON A.actor_id = AI.actor_id
JOIN BOX_OFFICE B ON AI.movie_id = B.movie_id
GROUP BY A.a_name;
-- Display the name of the movie(s) that collected the highest international collection.
SELECT movie_name, international_collection 
FROM MOVIES M
JOIN BOX_OFFICE B ON M.movie_id = B.movie_id
WHERE international_collection = (
  SELECT MAX(international_collection) FROM BOX_OFFICE
);
-- Create a view that shows movie names, their directors, and OTT rights.
CREATE VIEW Movie_Director_Rights AS
SELECT M.movie_name, D.d_name, R.OTT_rights
FROM MOVIES M
JOIN DIRECTOR D ON M.director_id = D.director_id
JOIN RIGHTS R ON M.movie_id = R.movie_id;
-- To see the data from the view:
SELECT * FROM Movie_Director_Rights;
-- Find actors who acted in more than one movie.
SELECT A.a_name, COUNT(*) AS num_movies
FROM ACTOR A
JOIN ACTS_IN AI ON A.actor_id = AI.actor_id
GROUP BY A.a_name
HAVING COUNT(*) > 1;
-- List producers who have worked with more than one director.
SELECT P.producer, COUNT(DISTINCT M.director_id) AS directors_count
FROM PRODUCTION P
JOIN PRODUCES PR ON P.producer_id = PR.producer_id
JOIN MOVIES M ON M.movie_id = PR.movie_id
GROUP BY P.producer
HAVING COUNT(DISTINCT M.director_id) > 1;
-- Show all actors and the movies they acted in, even if they only acted in one.
SELECT A.a_name, M.movie_name
FROM ACTOR A
JOIN ACTS_IN AI ON A.actor_id = AI.actor_id
JOIN MOVIES M ON AI.movie_id = M.movie_id
ORDER BY A.a_name;

CREATE VIEW Movie_Full_Info_View AS
SELECT 
    M.movie_id,
    M.movie_name,
    M.genre,
    M.length,
    M.rating,
    M.release_date,
    D.d_name AS director_name,
    B.verdict,
    B.gross,
    B.share,
    B.regional_collection,
    B.international_collection,
    R.OTT_rights,
    R.music_rights,
    R.satellite_rights,
    P.producer,
    P.production_company
FROM MOVIES M
LEFT JOIN DIRECTOR D ON M.director_id = D.director_id
LEFT JOIN BOX_OFFICE B ON M.movie_id = B.movie_id
LEFT JOIN RIGHTS R ON M.movie_id = R.movie_id
LEFT JOIN PRODUCES PR ON M.movie_id = PR.movie_id
LEFT JOIN PRODUCTION P ON PR.producer_id = P.producer_id;

SELECT * FROM Movie_Full_Info_View;