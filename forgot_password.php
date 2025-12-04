<?php
	require_once('DBconnect.php');
  session_start();

	if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['dob'])) {
		$name = $_POST['name'];
		$mail = $_POST['email'];
		$dob = $_POST['dob'];
	
		$sql = "SELECT user_id FROM customer WHERE name = '$name' AND email = '$mail' AND dob = '$dob'";
		$result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
	
		if(mysqli_num_rows($result) == 1) {
      $_SESSION['uid'] = $row['user_id'];
			header("Location: change_password.php"); 
		}
		else {
			echo "<h1>Invalid customer info, please enter correct details.</h1>";
		}
	}


?>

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
<body class="bg-light">
    <section style="height:400px;">
        <header class="p-3 text-bg-dark">
            <div class="container">
              <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <a href="#" class="d-flex align-items-center mb-2 mb-lg-0 mx-3 text-danger text-decoration-none">
                  <img src="./images/moon-stars-fill.svg" class="img-thumbnail mx-2" alt="moon image">
                  <h1>Night-night</h1>
                </a>
              </div>
            </div>
          </header>
    </section>

    <section style="height:500px;">
      <h1 class="text-center mb-3">Fill up with correct info</h1>
        <form action="forgot_password.php" method="post">
            <label for="question1" class="form-label">What is your name?</label>
            <input type="text" id="question1" name="name" class="form-control" placeholder="Example: Nahian">
            <label for="question2" class="form-label">Enter the email that you have provided.</label>
            <input type="email" id="question2" name="email" class="form-control" placeholder="Example: Nahian@yahoo.com">  
            <label for="question3" class="form-label">Enter your date of birth.</label>
            <input type="date" id="question3" name="dob" class="form-control">          
            <input type="submit" class="btn btn-outline-success my-4" value="Check">
        </form>
    </section>

    <section class="text-bg-secondary">
        <div class="container">
            <footer class="row row-cols-1 row-cols-sm-2 row-cols-md-5 py-5 my-5 border-top">
            
                <div class="col mb-3">
                    <img src="./images/moon-stars-fill.svg" class="img-thumbnail" alt="moon image">
                </div>
            
                <div class="col mb-3">
                    <h5>370 Project</h5>
                    <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Movie Theater</a></li>
                    </ul>
                </div>
            
                <div class="col mb-3">
                    <h5>Group-6 Members</h5>
                    <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Al-Nahian</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Sadman</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Nusrat</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Moontasir</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Akib</a></li>
                    </ul>
                </div>
            
                <div class="col mb-3">
                    <h5>Lab Faculties</h5>
                    <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Rakin Bin Rabbani</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">M. Shafiul Alam</a></li>
                    </ul>
                </div>
            </footer>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>