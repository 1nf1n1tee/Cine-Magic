<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Night-night</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <section>
        <header class="p-3 text-bg-dark">
            <div class="container">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                    <a href="cus_home.php" class="d-flex align-items-center mb-2 mb-lg-0 mx-3 text-danger text-decoration-none">
                        <img src="./images/moon-stars-fill.svg" class="img-thumbnail mx-2" alt="moon image">
                        <h1>Night-night</h1>
                    </a>
            
                    <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                        <li><a href="movie_list.php" class="nav-link px-2 text-success">Movie list</a></li>
                        <li><a href="trending and upcoming.php" class="nav-link px-2 text-success">Trending & Upcoming</a></li>
                        <li><a href="#" class="nav-link px-2 text-success">About</a></li>
                    </ul>
            
                    <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search" action="keyword_search.php" method="post">
                        <input type="text" class="form-control form-control-dark text-black" name="keyword" placeholder="Search Movies">
                        <input type="submit" class="btn btn-outline-primary mt-2" value="search">
                    </form>
                </div>
            </div>
        </header>
    </section>

    <hr>
    <section><h1>Trending</h1></section>
    <hr>

    <div class="container py-4">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 gy-3 my-3 text-center">
      <?php
	      require_once('DBconnect.php');
	
		  $sql = "SELECT * FROM movies ORDER BY release_date DESC LIMIT 3";
		  $result = mysqli_query($conn, $sql);
		
		  if(mysqli_num_rows($result) == 0) {
            echo "<h2> No Trending </h2>" ;
          }

          else {
            while($row = mysqli_fetch_assoc($result)) {

      ?>
              <div class="col">
                <div class="card">
                  <img src="<?php echo $row['image_src']; ?>" class="card-img-top" alt="<?php echo $row['movie_name']; ?>">
                  <div class="card-body h-300">
                      <h5 class="card-title"> <?php echo $row['movie_name']; ?></h5>
                      <a href="#" class="btn mt-auto btn-primary">View Details</a>
                      <a href="#" class="btn mt-auto btn-primary">Get Tickets</a>
                  </div>
                </div>
              </div>         
      <?php 
            }
          }
      ?>       
      </div>
    </div>

    <hr>

    <br>
    <br>

    <hr>
    <section><h1>Upcoming</h1></section>
    <hr>

    <div class="container py-4">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 gy-3 my-3 text-center">
      <?php
	      require_once('DBconnect.php');
	
		  $sql = "SELECT * FROM movies WHERE release_status = 'Upcoming' LIMIT 3";
		  $result = mysqli_query($conn, $sql);
		
		  if(mysqli_num_rows($result) == 0) {
            echo "<h2> No Upcoming </h2>" ;
          }

          else {
            while($row = mysqli_fetch_assoc($result)) {

      ?>
              <div class="col">
                <div class="card">
                  <img src="<?php echo $row['image_src']; ?>" class="card-img-top" alt="<?php echo $row['movie_name']; ?>">
                  <div class="card-body h-300">
                      <h5 class="card-title"> <?php echo $row['movie_name']; ?></h5>
                      <a href="#" class="btn mt-auto btn-primary">View Details</a>
                      <a href="#" class="btn mt-auto btn-primary">Get Tickets</a>
                  </div>
                </div>
              </div>         
      <?php 
            }
          }
      ?>       
      </div>
    </div>

    <hr>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>