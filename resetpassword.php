<?php
session_start(); // Start session

// Include database connection
include 'db.php'; // Ensure you have a database connection file

if(isset($_GET['token'])){
    $token = $_GET['token'];
    $query = "SELECT * FROM user_info WHERE reset_token='$token' AND reset_expire > NOW()";
    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) > 0){
        if(isset($_POST['password'])){
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $query = "UPDATE user_info SET password='$password', reset_token=NULL, reset_expire=NULL WHERE reset_token='$token'";
            mysqli_query($con, $query);
            echo "Password has been updated.";
        }
    } else {
        echo "Invalid or expired token.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet"/>

    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <!-- Custom styles -->
    <link rel="stylesheet" type="text/css" href="css/login_reg.css">
    <link rel="stylesheet" type="text/css" href="css/utils.css">
</head>
<body style="background-color: #999999;">
<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100 p-l-50 p-r-50 p-t-72 p-b-50">
            <form id="reset-password" class="login100-form validate-form" action="" method="post">
                <span class="login100-form-title p-b-59">
                    Reset Password
                </span>
                <div class="wrap-input100 validate-input" data-validate="Password is required">
                    <span class="label-input100">New Password</span>
                    <input class="input100" type="password" name="password" placeholder="*************" required>
                    <span class="focus-input100"></span>
                </div>
                <div class="container-login100-form-btn">
                    <div class="wrap-login100-form-btn">
                        <div class="login100-form-bgbtn"></div>
                        <button class="login100-form-btn" type="submit">
                            Submit
                        </button>
                    </div>
                </div>
                <div class="alert alert-danger"><h4 id="e_msg"></h4></div>
            </form>
        </div>
        <div class="login100-more" style="background-image: url('img/slider_1.jpg');"></div>
    </div>
</div>

<!-- Scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/login_reg.js"></script>
</body>
</html>
