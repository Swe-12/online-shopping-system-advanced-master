<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Shopping</title>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet"/>

    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>

    <!-- Slick -->
    <link type="text/css" rel="stylesheet" href="css/slick.css"/>
    <link type="text/css" rel="stylesheet" href="css/slick-theme.css"/>

    <!-- nouislider -->
    <link type="text/css" rel="stylesheet" href="css/nouislider.min.css"/>

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <!-- Custom stlylesheet -->
    <link type="text/css" rel="stylesheet" href="css/style.css"/>
    <link type="text/css" rel="stylesheet" href="css/accountbtn.css"/>

    <style>
        #navigation {
            background: #FF4E50;
            background: -webkit-linear-gradient(to right, #F9D423, #FF4E50);
            background: linear-gradient(to right, #F9D423, #FF4E50);
        }
        #header {
            background: #780206;
            background: -webkit-linear-gradient(to right, #061161, #780206);
            background: linear-gradient(to right, #061161, #780206);
        }
        #top-header {
            background: #870000;
            background: -webkit-linear-gradient(to right, #190A05, #870000);
            background: linear-gradient(to right, #190A05, #870000);
        }
        #footer {
            background: #7474BF;
            background: -webkit-linear-gradient(to right, #348AC7, #7474BF);
            background: linear-gradient(to right, #348AC7, #7474BF);
            color: #1E1F29;
        }
        #bottom-footer {
            background: #7474BF;
            background: -webkit-linear-gradient(to right, #348AC7, #7474BF);
            background: linear-gradient(to right, #348AC7, #7474BF);
        }
        .footer-links li a {
            color: #1E1F29;
        }
        .mainn-raised {
            margin: -7px 0px 0px;
            border-radius: 6px;
            box-shadow: 0 16px 24px 2px rgba(0, 0, 0, 0.14), 0 6px 30px 5px rgba(0, 0, 0, 0.12), 0 8px 10px -5px rgba(0, 0, 0, 0.2);
        }
        .glyphicon {
            display: inline-block;
            font: normal normal normal 14px/1 FontAwesome;
            font-size: inherit;
            text-rendering: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .glyphicon-chevron-left:before {
            content: "\f053"
        }
        .glyphicon-chevron-right:before {
            content: "\f054"
        }
    </style>
</head>
<body>
<!-- HEADER -->
<header>
    <!-- TOP HEADER -->
    <div id="top-header">
        <div class="container">
            <ul class="header-links pull-left">
                <li><a href="#"><i class="fa fa-phone"></i> +918637650984</a></li>
                <li><a href="#"><i class="fa fa-envelope-o"></i> onlineshop12@gmail.com</a></li>
                <li><a href="#"><i class="fa fa-map-marker"></i> Chennai</a></li>
            </ul>
            <ul class="header-links pull-right">
                <li><a href="#"><i class="fa fa-inr"></i> INR</a></li>
                <li>
                    <?php
                    include "db.php";
                    if (isset($_SESSION["uid"])) {
                        $sql = "SELECT first_name FROM user_info WHERE user_id='$_SESSION[uid]'";
                        $query = mysqli_query($con, $sql);
                        $row = mysqli_fetch_array($query);
                        echo '
                        <div class="dropdownn">
                            <a href="#" class="dropdownn" data-toggle="modal" data-target="#myModal"><i class="fa fa-user-o"></i> HI ' . $row["first_name"] . '</a>
                            <div class="dropdownn-content">
                                <a href="myorders.php"><i class="fa fa-shopping-basket" aria-hidden="true"></i>My Order</a>
                                <a href="profile.php"><i class="fa fa-user-circle" aria-hidden="true"></i>My Profile</a>
                                <a href="logout.php"><i class="fa fa-sign-in" aria-hidden="true"></i>Log out</a>
                            </div>
                        </div>';
                    } else {
                        echo '
                        <div class="dropdownn">
                            <a href="#" class="dropdownn" data-toggle="modal" data-target="#myModal"><i class="fa fa-user-o"></i> My Account</a>
                            <div class="dropdownn-content">
                                <a href="admin/login.php"><i class="fa fa-user" aria-hidden="true"></i>Admin</a>
                                <a href="signin_form.php"><i class="fa fa-sign-in" aria-hidden="true"></i>Login</a>
                                <a href="signup_form.php"><i class="fa fa-user-plus" aria-hidden="true"></i>Register</a>
                            </div>
                        </div>';
                    }
                    ?>
                </li>
            </ul>
        </div>
    </div>
    <!-- /TOP HEADER -->

    <!-- MAIN HEADER -->
    <div id="header">
        <div class="container">
            <div class="row">
                <!-- LOGO -->
                <div class="col-md-3">
                    <div class="header-logo">
                        <a href="index.php" class="logo">
                            <font style="font-style:normal; font-size: 33px;color: aliceblue;font-family: serif">
                                Online Shop
                            </font>
                        </a>
                    </div>
                </div>
                <!-- /LOGO -->
                <!-- ACCOUNT -->
                <div class="col-md-9 clearfix">
                    <div class="header-ctn pull-right">
                        <!-- Wishlist -->
                        <div>
                            <a href="wishlist.php">
                                <i class="fa fa-heart-o"></i>
                                <span>Your Wishlist</span>
                                <div id="wishlist-badge" class="qty">0</div>
                            </a>
                        </div>
                        <!-- /Wishlist -->
                        <!-- Cart -->
                        <div class="dropdown">
                            <a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                <i class="fa fa-shopping-cart"></i>
                                <span>Your Cart</span>
                                <div class="badge qty">0</div>
                            </a>
                            <div class="cart-dropdown">
                                <div class="cart-list" id="cart_product"></div>
                                <div class="cart-btns">
                                    <a href="cart.php" style="width:100%;"><i class="fa fa-edit"></i> edit cart</a>
                                </div>
                            </div>
                        </div>
                        <!-- /Cart -->

                        <!-- Menu Toogle -->
                        <div class="menu-toggle">
                            <a href="#">
                                <i class="fa fa-bars"></i>
                                <span>Menu</span>
                            </a>
                        </div>
                        <!-- /Menu Toogle -->
                    </div>
                </div>
                <!-- /ACCOUNT -->
            </div>
        </div>
    </div>
    <!-- /MAIN HEADER -->
</header>
<!-- /HEADER -->

<div class="modal fade" id="Modal_login" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php include "login_form.php"; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="Modal_register" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php include "register_form.php"; ?>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/slick.min.js"></script>
<script src="js/nouislider.min.js"></script>
<script src="js/jquery.zoom.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
