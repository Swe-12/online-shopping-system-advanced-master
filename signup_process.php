<?php
require 'vendor/autoload.php'; // Include the Twilio PHP SDK
require 'db.php'; // Include the database connection file

use Twilio\Rest\Client;

// Twilio credentials
$account_sid = '';
$auth_token = '';
$twilio_number = '';

$client = new Client($account_sid, $auth_token);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $first_name = $_POST['f_name'];
    $last_name = $_POST['l_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    $repassword = $_POST['repassword'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];

    // Validate input data
    if (empty($first_name) || empty($last_name) || empty($email) || empty($mobile) || empty($password) || empty($repassword) || empty($address1) || empty($address2)) {
        echo "All fields are required.";
        exit;
    }

    if ($password !== $repassword) {
        echo "Passwords do not match.";
        exit;
    }

    // Check if mobile or email already exists
    $stmt = $conn->prepare("SELECT * FROM user_info WHERE email=? OR mobile=?");
    $stmt->bind_param("ss", $email, $mobile);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Email or Mobile number already exists.";
        exit;
    }

    // Generate OTP
    $otp = rand(100000, 999999);
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert user data and OTP into the database
    $stmt = $conn->prepare("INSERT INTO user_info (first_name, last_name, email, password, mobile, address1, address2, otp, otp_expiry) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $first_name, $last_name, $email, $hashed_password, $mobile, $address1, $address2, $otp, $otp_expiry);

    if ($stmt->execute()) {
        // Send OTP via Twilio
        try {
            $client->messages->create(
                $mobile,
                array(
                    'from' => $twilio_number,
                    'body' => 'Your OTP code is: ' . $otp
                )
            );
            echo "OTP Sent";
        } catch (Exception $e) {
            echo "Error sending OTP: " . $e->getMessage();
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
