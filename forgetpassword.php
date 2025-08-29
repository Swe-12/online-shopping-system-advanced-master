<?php
// Start the session
session_start();

// Include your database connection file
include 'db.php'; // Adjust the path as needed

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer/src/Exception.php';
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';

// Redirect logged-in users to index.php
if (isset($_SESSION["uid"])) {
    header('Location: index.php');
    exit();
}

$success_msg = $error_msg = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['requestotp'])) {
        $email = isset($_POST['email']) ? $_POST['email'] : '';

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Escape the email input
            $email = $con->real_escape_string($email);

            // Check if the email exists in the database
            $result = $con->query("SELECT user_id FROM user_info WHERE email='$email'");

            if ($result->num_rows > 0) {
                // Generate a unique OTP
                $otp = rand(100000, 999999);

                // Set OTP expiry (e.g., 10 minutes from now)
                $expiry = date("Y-m-d H:i:s", strtotime('+10 minutes'));

                // Insert OTP and expiry into the database
                $stmt = $con->prepare("UPDATE user_info SET otp=?, otp_expiry=? WHERE email=?");
                $stmt->bind_param("sss", $otp, $expiry, $email);
                $stmt->execute();
                $stmt->close();

                // Send OTP using PHPMailer
                $mail = new PHPMailer(true);
                try {
                    //Server settings
                    $mail->SMTPDebug = 0; // Enable verbose debug output (set to 2 for more detailed output)
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
                    $mail->SMTPAuth = true;
                    $mail->Username = 'o2310470@gmail.com'; // SMTP username
                    $mail->Password = 'yonr oxys epde ptaj'; // SMTP password
                    $mail->SMTPSecure = 'ssl'; // Enable SSL encryption
                    $mail->Port = 465; // TCP port to connect to

                    //Recipients
                    $mail->setFrom('o2310470@gmail.com', 'Online shop');
                    $mail->addAddress($email); // Add a recipient

                    // Content
                    $mail->isHTML(true); // Set email format to HTML
                    $mail->Subject = 'Your OTP for Password Reset';
                    $mail->Body = "Your OTP for registering your name in Swetha's heart is <b>$otp</b>. It's valid only for 10 minutes.";

                    $mail->send();
                    $success_msg = 'An OTP has been sent to your email address.';
                    $_SESSION['email'] = $email; // Store the email in session
                } catch (Exception $e) {
                    $error_msg = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                $error_msg = 'No account found with that email address.';
            }
        } else {
            $error_msg = 'Please enter a valid email address.';
        }
    } elseif (isset($_POST['verify_otp'])) {
        if (isset($_SESSION['email'])) {
            $email = $_SESSION['email'];
            $otp = isset($_POST['otp']) ? $_POST['otp'] : '';
            $newPassword = isset($_POST['new_password']) ? $_POST['new_password'] : '';

            // Escape the inputs
            $otp = $con->real_escape_string($otp);
            $newPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            // Debugging: Log the OTP and expiry values
            $stmt = $con->prepare("SELECT otp, otp_expiry FROM user_info WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($storedOtp, $storedExpiry);
            $stmt->fetch();
            $stmt->close();

            // Debug output
            // echo "Stored OTP: $storedOtp, Stored Expiry: $storedExpiry<br>";
            // echo "Entered OTP: $otp<br>";

            // Check if the OTP is valid and not expired
            if ($otp === $storedOtp && $storedExpiry > date("Y-m-d H:i:s")) {
                // Update the password and clear OTP
                $stmt = $con->prepare("UPDATE user_info SET password=?, otp=NULL, otp_expiry=NULL WHERE email=?");
                $stmt->bind_param("ss", $newPassword, $email);
                $stmt->execute();
                $stmt->close();

                $success_msg = 'Password reset successfully.';
                unset($_SESSION['email']); // Clear the session email
                header('Location: signin_form.php'); // Redirect to signin form
                exit();
            } else {
                $error_msg = 'Invalid OTP or OTP expired. Please request a new OTP.';
                unset($_SESSION['email']); // Clear the session email
            }
        } else {
            $error_msg = 'Session expired. Please request a new OTP.';
        }
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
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
    <style>
        /* Your custom styles here */
    </style>
</head>
<body style="background-color: #999999;">
<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100 p-l-50 p-r-50 p-t-72 p-b-50">
            <form id="forgot-password" class="login100-form validate-form" action="" method="post">
                <span class="login100-form-title p-b-59">
                    Forgot Password
                </span>
                <?php if (!isset($_SESSION['email'])): ?>
                    <div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
                        <span class="label-input100">Email</span>
                        <input class="input100" type="email" name="email" placeholder="Email address..." required>
                        <span class="focus-input100"></span>
                    </div>
                    <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button class="login100-form-btn" type="submit" name="requestotp">
                                Request OTP
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="wrap-input100 validate-input" data-validate="OTP is required">
                        <span class="label-input100">OTP</span>
                        <input class="input100" type="text" name="otp" placeholder="Enter OTP" required>
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Password is required">
                        <span class="label-input100">New Password</span>
                        <input class="input100" type="password" name="new_password" placeholder="New Password" required>
                        <span class="focus-input100"></span>
                    </div>
                    <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button class="login100-form-btn" type="submit" name="verify_otp">
                                Reset Password
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if($error_msg): ?>
                    <div class="alert alert-danger"><h4><?php echo $error_msg; ?></h4></div>
                <?php endif; ?>
                <?php if($success_msg): ?>
                    <div class="alert alert-success"><h4><?php echo $success_msg; ?></h4></div>
                <?php endif; ?>
            </form>
        </div>
        <div class="login100-more" style="background-image: url('img/slider_1.jpg');"></div>
    </div>
</div>

<!-- Scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/login_reg.js"></script>
<script src="js/actions.js"></script>

</body>
</html>
