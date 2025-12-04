<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD MOVIES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Additional styles can be added here */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .form-title {
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            font-weight: bold;
        }
        .text-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<section>
    <header class="p-3 text-bg-dark">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <a href="emp_home.php" class="d-flex align-items-center mb-2 mb-lg-0 mx-3 text-danger text-decoration-none">
                  <img src="./images/moon-stars-fill.svg" class="img-thumbnail mx-2" alt="moon image">
                  <h1>Night-night</h1>
                </a>
        
                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                  <li><a href="add_movies.php" class="nav-link px-2 text-success">Add Movies</a></li>
                  <li><a href="pay_upload.php" class="nav-link px-2 text-success">Payment Upload</a></li>
                </ul>
            </div>
        </div>
    </header>
</section>

<div class="content mt-5">
    <div class="form-container">
        <h2 class="form-title">Add Movie</h2>
        <form class="form" method="POST" action="add_movies.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title" class="form-label">Movie ID</label>
                <input id="movie_id" name="movie_id" class="text-input" required type="text" placeholder="Enter the unique id of the movie">
            </div>
            <div class="form-group">
                <label for="title" class="form-label">Movie Title</label>
                <input id="title" name="title" class="text-input" required type="text" placeholder="Enter the title of the movie">
            </div>
            <div class="form-group">
                <label for="maturity_rating" class="form-label">Maturity Rating</label>
                <input id="maturity_rating" name="maturity_rating" class="text-input" required type="text" placeholder="Enter maturity rating (e.g., PG-13)">
            </div>
            <div class="form-group">
                <label for="released_status" class="form-label">Released Status</label>
                <select id="released_status" name="released_status" class="text-input" required>
                    <option value="Released">Released</option>
                    <option value="Unreleased">Upcoming</option>
                </select>
            </div>
            <div class="form-group">
                <label for="casts" class="form-label">Casts</label>
                <input id="casts" name="casts" class="text-input" required type="text" placeholder="Enter casts separated by commas">
            </div>
            <div class="form-group">
                <label for="director" class="form-label">Director</label>
                <input id="director" name="director" class="text-input" required type="text" placeholder="Enter director's name (if multiple then, separated by commas)">
            </div>
            <div class="form-group">
                <label for="writer" class="form-label">Writer</label>
                <input id="writer" name="writer" class="text-input" required type="text" placeholder="Enter writer's name (if multiple then, separated by commas)">
            </div>
            <div class="form-group">
                <label for="summary" class="form-label">Summary</label>
                <textarea id="summary" name="summary" class="text-input" required placeholder="Enter movie summary"></textarea>
            </div>
            <div class="form-group">
                <label for="image" class="form-label">Upload Image</label>
                <input id="image" name="image" class="text-input" type="file">
            </div>
            <div class="form-group">
                <button type="submit" name="createmovie" class="button">Add Movie</button>
            </div>
        </form>

        <?php
            require_once('DBconnect.php');

            if(isset($_POST["createmovie"])) {
                $movieid = $_POST["movie_id"];
                $title = $_POST["title"];
                $maturity_rating = $_POST["maturity_rating"];
                $released_status = $_POST["released_status"];
                $casts = $_POST["casts"];
                $director = $_POST["director"];
                $writer = $_POST["writer"];
                $summary = $_POST["summary"];
                $filename = $_FILES["image"]["name"];
                $tempname = $_FILES["image"]["tmp_name"];
                $folder = "images/" . $filename;


                move_uploaded_file($tempname, $folder);

                $sql = "INSERT INTO `movies` (`movie_id`, `movie_name`, `release_status`, `maturity_rating`, `image_src`, `director`, `writer`, `cast`, `summary`) VALUES ('$movieid', '$title', '$released_status', '$maturity_rating', '$folder', '$director', '$writer', '$casts', '$summary')";
                
                $result = mysqli_query($conn, $sql);

                if($result) {
                    echo "<p style='color: green; font-weight: bold;'>Movie '$title' Added Successfully!</p>";
                }
                else {
                    echo "<p style='color: green; font-weight: bold;'>There is an error!!</p>";
                }
            }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>