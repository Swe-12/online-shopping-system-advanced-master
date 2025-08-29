<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["uid"])) {
    header('Location: index.php');
    exit();
}

include 'db.php'; // Ensure this file contains your database connection settings
include 'headerforprof.php'; // Ensure this file exists and contains your header HTML
$uid = $_SESSION["uid"];
$query = "SELECT * FROM user_info WHERE user_id='$uid'";
$result = mysqli_query($con, $query);
$user = mysqli_fetch_assoc($result);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = mysqli_real_escape_string($con, $_POST['f_name']);
    $lname = mysqli_real_escape_string($con, $_POST['l_name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $address1 = mysqli_real_escape_string($con, $_POST['address1']);
    $address2 = mysqli_real_escape_string($con, $_POST['address2']);
    $phone = mysqli_real_escape_string($con, $_POST['mobile']);

    $update_query = "UPDATE user_info SET first_name='$fname', last_name='$lname', email='$email', address1='$address1', address2='$address2', mobile='$phone' WHERE user_id='$uid'";
    if (mysqli_query($con, $update_query)) {
        $message = "Profile updated successfully.";
    } else {
        $message = "Error updating profile: " . mysqli_error($con);
    }

    $query = "SELECT * FROM user_info WHERE user_id='$uid'";
    $result = mysqli_query($con, $query);
    $user = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profile Page</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet"/>

    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <link rel="stylesheet" type="text/css" href="css/profile.css">

    <style>
        .profile-container {
            background-color: #FF4E50;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 130vh;
            font-family: 'Montserrat', sans-serif;
        }
        .limiter {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container-profile100 {
            width: 100%;
            max-width: 600px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            padding: 50px 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .profile100-form {
            width: 100%;
        }
        .container-profile100-form-btn {
            display: flex;
            justify-content: space-between;
        }
        .profile100-form-title {
            display: block;
            font-size: 30px;
            color: #333;
            line-height: 1.2;
            text-align: center;
            padding-bottom: 30px;
        }
        .wrap-input100 {
            position: relative;
            width: 100%;
            border-bottom: 2px solid #d9d9d9;
            margin-bottom: 30px;
        }
        .input100 {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            line-height: 1.2;
            font-size: 18px;
            display: block;
            width: 100%;
            height: 40px;
            background: transparent;
            padding: 0 5px;
        }
        .label-input100 {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            font-size: 18px;
            line-height: 1.2;
            text-align: left;
            padding-bottom: 10px;
        }
        .focus-input100 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #6a7dfe;
            transition: width 0.4s;
        }
        .input100:focus + .focus-input100 {
            width: 100%;
        }
        .profile100-form-btn, .edit-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 20px;
            min-width: 160px;
            height: 50px;
            background-color: #6a7dfe;
            border-radius: 25px;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            color: #fff;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: all 0.4s;
        }
        .profile100-form-btn:hover, .edit-btn:hover {
            background-color: #333;
        }
        .container-profile100-form-msg {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px 15px;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            color: green;
        }
        .container-profile100-form-msg.error {
            color: red;
        }
    </style>
</head>
<body>
<div class="profile-container">
    <div class="limiter">
        <div class="container-profile100">
            <form id="profile_form" method="POST" class="profile100-form validate-form">
                <span class="profile100-form-title p-b-59">Profile</span>

                <div class="wrap-input100 validate-input" data-validate="First Name is required">
                    <span class="label-input100">First Name</span>
                    <input class="input100" type="text" name="f_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" readonly>
                    <span class="focus-input100"></span>
                </div>

                <div class="wrap-input100 validate-input" data-validate="Last Name is required">
                    <span class="label-input100">Last Name</span>
                    <input class="input100" type="text" name="l_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" readonly>
                    <span class="focus-input100"></span>
                </div>

                <div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
                    <span class="label-input100">Email</span>
                    <input class="input100" type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    <span class="focus-input100"></span>
                </div>

                <div class="wrap-input100 validate-input" data-validate="Address is required">
                    <span class="label-input100">Address</span>
                    <input class="input100" type="text" name="address1" value="<?php echo htmlspecialchars($user['address1']); ?>" readonly>
                    <span class="focus-input100"></span>
                </div>

                <div class="wrap-input100 validate-input" data-validate="City is required">
                    <span class="label-input100">City</span>
                    <input class="input100" type="text" name="address2" value="<?php echo htmlspecialchars($user['address2']); ?>" readonly>
                    <span class="focus-input100"></span>
                </div>

                <div class="wrap-input100 validate-input" data-validate="Phone is required">
                    <span class="label-input100">Phone</span>
                    <input class="input100" type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" readonly>
                    <span class="focus-input100"></span>
                </div>

                <div class="container-profile100-form-btn">
                    <div class="wrap-profile100-form-btn">
                    <button type="button" class="edit-btn" id="edit-btn">Edit</button>
                    </div>
                    <button class="profile100-form-btn" type="submit" style="display: none;" id="save-btn">Save Changes</button>
                </div>

                <?php if ($_SERVER["REQUEST_METHOD"] == "POST") { ?>
                    <div class="container-profile100-form-msg <?php echo $message ? '' : 'error'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/profile.js"></script>
<script>
    document.getElementById('edit-btn').addEventListener('click', function() {
        let inputs = document.querySelectorAll('.input100');
        inputs.forEach(input => {
            input.removeAttribute('readonly');
        });
        document.getElementById('save-btn').style.display = 'block';
        this.style.display = 'none';
    });
</script>

</body>
</html>
<?php
include "footer.php";
?>
