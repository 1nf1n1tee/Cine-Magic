<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    <link rel="stylesheet" href="style.css">
</head>
<body background="Payment Page.gif">
    <?php
    require_once(DBconnect.php);

    if(isset($_POST['paycheck'])) {
        $user_id = $_POST["user_id"];
        $transaction_id = $_POST["transaction_num"];
        $phone_num = $_POST["phone"];

        $sql = "SELECT * FROM payment WHERE transaction_id = '$transaction_id' and phn_num = '$phone_num' ";

        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) == 0) {
            echo "<h3>No transaction as such was found!</h3>";
        }

        else {
            $sql2 = "UPDATE payment SET cus_id = '$user_id' WHERE transaction_id = '$transaction_id' and phn_num = '$phone_num'";
            $result2 = mysqli_query($conn, $sql2);
            if($result2) {
                echo "<h3>Payment Done. Hurray</h3>";
            }

            else {
                echo "<h3>payment not done. Something went wrong!!</h3>";
            }
        }
    }
    ?>

    <div id = "payment-div">
        <h2>You have to pay you know..</h2>

        /* <p class = "note">Payment successful</p> */

        <form action="Payment.php" method="post">
            <input type='text' name= "user_id" id= "name" placeholder="Enter your user id"><br>
            <input type='text' name= "transaction_num" id= "transaction_num" placeholder= "Enter transaction id"><br>
            <input type='text' name= "phone" id= "phone" placeholder="Phone number"><br>
            <button type ='submit' name='paycheck' class="push">Proceed</button>

        </form>
        </div>
</body>
</html>