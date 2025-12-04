<?php
	require_once('DBconnect.php');

    if(isset($_GET['movie'])) {
        $movie = $_GET['movie'];
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('bg8.gif');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
        .container {
            max-width: 600px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8); /* Add a semi-transparent background to make the content more readable */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        img {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
        p {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- PHP code commented out
        <?php
            require_once('DBconnect.php');
	
            $sql = "SELECT * FROM movies WHERE movie_id = '$movie'";
            $result = mysqli_query($conn, $sql);
      
            if(mysqli_num_rows($result) == 0) {
                echo "<h2> Sorry. No movie found. </h2>" ;
            }

            else {
                $row = mysqli_fetch_assoc($result);
        ?>
        -->

        <!-- Sample static content for testing -->
        <img src="sample_image.jpg" alt="Sample Movie Poster">
        <p>This is a sample movie description.</p>

        <?php
            }
        ?>
    </div>
</body>
</html>
