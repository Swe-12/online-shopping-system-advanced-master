<?php
require 'db.php'; // Include the database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];
    $mobile = $_POST['mobile'];

    // Check OTP validity
    $stmt = $conn->prepare("SELECT * FROM user_info WHERE mobile=? AND otp=? AND otp_expiry > NOW()");
    $stmt->bind_param("ss", $mobile, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // OTP is valid, mark user as verified and clear OTP
        $stmt = $conn->prepare("UPDATE user_info SET otp=NULL, otp_expiry=NULL WHERE mobile=?");
        $stmt->bind_param("s", $mobile);

        if ($stmt->execute()) {
            echo "OTP Verified";
        } else {
            echo "Error updating user status: " . $stmt->error;
        }
    } else {
        echo "Invalid or expired OTP.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
