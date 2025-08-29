<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



function sendOTP($email, $otp) {
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Set the SMTP server to send through
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@example.com'; // SMTP username
        $mail->Password = 'your-email-password'; // SMTP password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('your-email@example.com', 'Your Website');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body    = 'Your OTP code is ' . $otp;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'signup') {
        // Signup
        $f_name = $_POST['f_name'];
        $l_name = $_POST['l_name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $address1 = $_POST['address1'];
        $address2 = $_POST['address2'];

        // Generate OTP
        $otp = rand(100000, 999999);
        
        // Save user data in session
        $_SESSION['signup_data'] = [
            'f_name' => $f_name,
            'l_name' => $l_name,
            'email' => $email,
            'mobile' => $mobile,
            'password' => $password,
            'address1' => $address1,
            'address2' => $address2,
            'otp' => $otp
        ];

        // Send OTP email
        if (sendOTP($email, $otp)) {
            echo json_encode(['status' => 'success', 'message' => 'OTP sent to your email.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send OTP.']);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
        // OTP Verification
        $user_otp = $_POST['otp'];
        
        // Check if OTP matches
        if ($user_otp == $_SESSION['signup_data']['otp']) {
            // Save user data to the database
            $stmt = $mysqli->prepare("INSERT INTO users (first_name, last_name, email, mobile, password, address1, address2) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $_SESSION['signup_data']['f_name'], $_SESSION['signup_data']['l_name'], $_SESSION['signup_data']['email'], $_SESSION['signup_data']['mobile'], $_SESSION['signup_data']['password'], $_SESSION['signup_data']['address1'], $_SESSION['signup_data']['address2']);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Account created successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to create account.']);
            }

            $stmt->close();
            $mysqli->close();
            
            // Clear session data
            session_unset();
            session_destroy();
            
            // Redirect to index.php
            header('Location: index.php');
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid OTP.']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up</title>
    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet"/>
    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>
    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/login_reg.css">
    <link rel="stylesheet" type="text/css" href="css/utils.css">
</head>
<body style="background-color: #999999;">
    <div class="limiter">
        <div class="container-login100">
            <div class="login100-more" style="background-image: url('img/erik-mclean-nfoRa6NHTbU-unsplash.jpg');-webkit-transform: scaleX(-1); transform: scaleX(-1);"></div>
            <div class="wrap-login100 p-l-50 p-r-50 p-t-72 p-b-50">
                <form id="signup_form" class="login100-form validate-form">
                    <span class="login100-form-title p-b-59">Sign Up</span>
                    <div class="wrap-input100 validate-input" data-validate="Name is required">
                        <span class="label-input100">Full Name</span>
                        <input class="input100" type="text" name="f_name" id="f_name" placeholder="First Name">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Name is required">
                        <span class="label-input100">Last Name</span>
                        <input class="input100" type="text" name="l_name" id="l_name" placeholder="Last Name">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
                        <span class="label-input100">Email</span>
                        <input class="input100" type="email" name="email" placeholder="Email address...">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Mobile no is required">
                        <span class="label-input100">Mobile</span>
                        <input class="input100" type="text" name="mobile" id="mobile" placeholder="Mobile...">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Password is required">
                        <span class="label-input100">Password</span>
                        <input class="input100" type="password" name="password" id="password" placeholder="*************">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Repeat Password is required">
                        <span class="label-input100">Repeat Password</span>
                        <input class="input100" type="password" name="repassword" id="repassword" placeholder="*************">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="Address is required">
                        <span class="label-input100">Address</span>
                        <input class="input100" type="text" name="address1" id="address1" placeholder="Address">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input" data-validate="City is required">
                        <span class="label-input100">City</span>
                        <input class="input100" type="text" name="address2" id="address2" placeholder="City">
                        <span class="focus-input100"></span>
                    </div>
                    <div class="flex-m w-full p-b-33">
                        <div class="contact100-form-checkbox">
                            <input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
                            <label class="label-checkbox100" for="ckb1">
                                <span class="txt1">
                                    I agree to the
                                    <a href="#" class="txt2 hov1">Terms of Use</a>
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button class="login100-form-btn" type="button" id="signup_btn">Sign Up</button>
                        </div>
                        <a href="signin_form.php" class="dis-block txt3 hov1 p-r-30 p-t-10 p-b-10 p-l-30">
                            Sign in
                            <i class="fa fa-long-arrow-right m-l-5"></i>
                        </a>
                        <a href="index.php" class="dis-block txt3 hov1 p-r-30 p-t-40 p-b-10 p-l-180">
                            Skip SignUp
                            <i class="fa fa-long-arrow-right m-l-5"></i>
                        </a>
                        <div class="col-md-8" id="signup_msg"></div>
                    </div>
                    <!-- OTP Section -->
                    <div id="otp_section" style="display:none;">
                        <div class="wrap-input100 validate-input" data-validate="OTP is required">
                            <span class="label-input100">Enter OTP</span>
                            <input class="input100" type="text" name="otp" id="otp" placeholder="Enter OTP">
                            <span class="focus-input100"></span>
                        </div>
                        <button class="login100-form-btn" type="button" id="verify_otp_btn">Verify OTP</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#signup_btn').on('click', function() {
                $.ajax({
                    url: 'signup_verification.php',
                    type: 'POST',
                    data: {
                        action: 'signup',
                        f_name: $('#f_name').val(),
                        l_name: $('#l_name').val(),
                        email: $('input[name="email"]').val(),
                        mobile: $('#mobile').val(),
                        password: $('#password').val(),
                        address1: $('#address1').val(),
                        address2: $('#address2').val()
                    },
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.status === 'success') {
                            $('#signup_form').hide();
                            $('#otp_section').show();
                        } else {
                            alert(result.message);
                        }
                    }
                });
            });

            $('#verify_otp_btn').on('click', function() {
                $.ajax({
                    url: 'signup_verification.php',
                    type: 'POST',
                    data: {
                        action: 'verify_otp',
                        otp: $('#otp').val()
                    },
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.status === 'success') {
                            window.location.href = 'index.php';
                        } else {
                            alert(result.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
