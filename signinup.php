<?php

require_once('DBconnect.php');
session_start();

  // Checking Signin
  
  if(isset($_POST["signinsubmit"])) {
  
    $usernameemail = $_POST["signinusernameemail"];
    $password = $_POST["signinpassword"];
    $selectedRole = $_POST["signin_role"];
    
    if ($selectedRole === "Customer") {
        $result = mysqli_query($conn, "SELECT * FROM Customer WHERE (user_id = '$usernameemail' OR email = '$usernameemail')");
    } elseif ($selectedRole === "Employee") {
        $result = mysqli_query($conn, "SELECT * FROM Employee WHERE (user_id = '$usernameemail' OR email = '$usernameemail')");
    }
    
    if (isset($result) && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    
      if($password == $row['password']) {
        $_SESSION["login"] = true;
        $_SESSION["id"] = $row["user_id"];

        if ($selectedRole === "Employee") {
            header("Location: emp_home.php");
        } 
        else {
            header("Location: cus_home.php");
        }
            
       }
       else {
          echo "<script> alert('Wrong Password'); </script>";
       }
    
    }
    else {
       echo "<script> alert('User Not Registered'); </script>";
    }
  }

  // Checking Sign Up

  if(isset($_POST["signupsubmit"])) {
    
    $name = $_POST["signupname"];
    $username = $_POST["signupusername"];
    $email = $_POST["signupemail"];
    $password = $_POST["signuppassword"];
    $confirmpassword = $_POST["signupconfirmpassword"];
    $dob = $_POST["signupdob"];
    $role = $_POST['signup_role'];
    $duplicate = mysqli_query($conn, "SELECT * FROM Customer WHERE user_id = '$username' OR email = '$email'");
  
    if(mysqli_num_rows($duplicate) > 0) {
        echo "<script> alert('Username or Email Has Already Taken'); </script>";
    }
    else {
        if($password == $confirmpassword) {
            // Insert data into the customer table
            $query = "INSERT INTO Customer (name, user_id, email, password, dob) VALUES ('$name', '$username', '$email', '$password', '$dob')";
            mysqli_query($conn, $query);
            
            echo "<script> alert('Registration Successful'); </script>";
        }
        else {
            echo "<script> alert('Password Does Not Match'); </script>";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles.css">
    <title>Sign In/Sign Up</title>
    <style>
    #signin_role {
            padding: 10px;
            font-size: 12px;
            border-radius: 5px;
            margin-bottom: 15px; /* Added margin to create space */
            width: 50%; /* Added to make the dropdown full width */
        }

        #signin_submit {
            margin-top: 15px; /* Moved the sign in button down */
        }
    </style>  
 </head>

 <body>
    <div>
    <a href="signinup.php" style="font-size: 24px; font-size: 24px; font-weight: bold; position: relative; top: -5px;">
              Night-night
    </a>
    </div>

<div class="container" id="container">
    <!-- SIGN UP DIV -->
    <div class="form-container sign-up-container">
    <form action="" method="POST">
        <h1>Create Account</h1>
        <input type="text" name="signupname" id="signupname" required value="" placeholder="Name" style="font-size: 14px; padding: 8px;" />
        <input type="text" name="signupusername" id="signupusername" required value="" placeholder="Username" style="font-size: 14px; padding: 8px;" />
        <input type="email" name="signupemail" id="signupemail" required value="" placeholder="Email" style="font-size: 14px; padding: 8px;" />
        <input type="password" name="signuppassword" id="signuppassword" required value="" placeholder="Password" style="font-size: 14px; padding: 8px;" />
        <input type="password" name="signupconfirmpassword" id="signupconfirmpassword" required value="" placeholder="Confirm Password" style="font-size: 14px; padding: 8px;" />
        <input type="date" name="signupdob" id="signupdob" required placeholder="Date of Birth" style="font-size: 14px; padding: 8px;" />
        <select name="signup_role" id="signup_role" class="signup_role_dropdown" required style="font-size: 14px; padding: 8px;">
            <option value="">Select a role</option>
            <option value="Customer">Customer</option>
        </select>
        <button type="submit" name="signupsubmit" class="signupsubmitbutton" style="font-size: 14px; padding: 8px;">Sign Up</button>
    </form>
</div>

    <!-- SIGN IN DIV -->
    <div class="form-container sign-in-container">
        <form action="" method="POST">
            <h1>Sign in</h1>
            <input type="text" name="signinusernameemail" id="signinusernameemail" required value="" placeholder="Email or Username"/>
            <input type="password" name="signinpassword" id="signinpassword" required value="" placeholder="Password"/>
            <select name="signin_role" id="signin_role" required>
                <option value="">Select a role</option>
                <option value="Customer">Customer</option>
                <option value="Employee">Employee</option>
            </select>
            <h5>
                <a href="forgot_password.php" class="nav-link px-2 text-success">
                    Forgot Password?
                </a>
            </h5>
            <button type="submit" name="signinsubmit">Sign In</button>
        </form>
    </div>

    <!-- SIDE PANEL DIV -->
    <div class="overlay-container">
        <div class="overlay">
            <div class="overlay-panel overlay-left">
                <h1>Welcome Back!</h1>
                <p>To access all the amazing movies and to book seats on our site, please sign in here</p>
                <button class="ghost" id="signIn">Sign In</button>
            </div>
            <div class="overlay-panel overlay-right">
                <h1>Hello, Friend!</h1>
                <p>Don't have an account yet? No problem, sign up and start watching your favourite movies with us.</p>
                <button class="ghost" id="signUp">Sign Up</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn');
const container = document.getElementById('container');

signUpButton.addEventListener('click', () => {
    container.classList.add("right-panel-active");
});

signInButton.addEventListener('click', () => {
    container.classList.remove("right-panel-active");
});
</script>

</body>
</html>