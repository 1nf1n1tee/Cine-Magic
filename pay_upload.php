<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Night-night</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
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
                <a href="pay_upload.php" class="d-flex align-items-center mb-2 mb-lg-0 mx-3 text-danger text-decoration-none">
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
        <h2 class="form-title">Payment Upload</h2>
        <form class="form" method="POST" action="pay_upload.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="tran_id" class="form-label">Transaction ID</label>
                <input id="tran_id" name="tran_id" class="text-input" required type="text" placeholder="Enter the transaction id">
            </div>
            <div class="form-group">
                <label for="phn" class="form-label">Phone Number</label>
                <input id="phn" name="phn" required type="tel" placeholder="Enter the phone number">
            </div>
            <div class="form-group">
                <button type="submit" name="uploadit" class="button">Insert Pay Info</button>
            </div>
        </form>

<?php
require_once('DBconnect.php');
if(isset($_POST["uploadit"])) {
    $tran_id = $_POST["tran_id"];
    $phn = $_POST["phn"];

    $sql = "INSERT INTO `payment` (`transaction_id`, `phn_num`) VALUES ('$tran_id', '$phn')";

    $result = mysqli_query($conn, $sql);

    if($result) {
        echo "<p style='color: green; font-weight: bold;'>Payment info added</p>";
    }
    else {
        echo "<p style='color: green; font-weight: bold;'>There is an error!!</p>";
    }
}
?>






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>