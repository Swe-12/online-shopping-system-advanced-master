<?php
include "header.php";
?>
<!-- /BREADCRUMB -->
<script type="text/javascript">
    jQuery(document).ready(function($) {
        $(".scroll").click(function(event) {        
            event.preventDefault();
            $('html,body').animate({scrollTop:$(this.hash).offset().top},900);
        });
    });
</script>
<script>
    (function (global) {
        if(typeof (global) === "undefined") {
            throw new Error("window is undefined");
        }
        var _hash = "!";
        var noBackPlease = function () {
            global.location.href += "#";
            global.setTimeout(function () {
                global.location.href += "!";
            }, 50);
        };
        global.onhashchange = function () {
            if (global.location.hash !== _hash) {
                global.location.hash = _hash;
            }
        };
        global.onload = function () {        
            noBackPlease();
            document.body.onkeydown = function (e) {
                var elm = e.target.nodeName.toLowerCase();
                if (e.which === 8 && (elm !== 'input' && elm  !== 'textarea')) {
                    e.preventDefault();
                }
                e.stopPropagation();
            };        
        };
    })(window);
</script>

<!-- SECTION -->
<div class="section main main-raised">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Product main img -->
            <?php 
                include 'db.php';
                $product_id = $_GET['p'];
                $sql = "SELECT * FROM products AS P, categories AS C WHERE P.product_cat = C.cat_id AND P.product_id = '$product_id'";
                if (!$con) {
                    die("Connection failed: " . mysqli_connect_error());
                }
                $result = mysqli_query($con, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo '
                        <div class="col-md-5 col-md-push-2">
                            <div id="product-main-img">
                                <div class="product-preview">
                                    <img src="product_images/'.$row['product_image'].'" alt="">
                                </div>
                                <!-- Additional product previews -->
                            </div>
                        </div>
                        <div class="col-md-2 col-md-pull-5">
                            <div id="product-imgs">
                                <div class="product-preview">
                                    <img src="product_images/'.$row['product_image'].'" alt="">
                                </div>
                                <!-- Additional product previews -->
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="product-details">
                                <h2 class="product-name">'.$row['product_title'].'</h2>
                                <div id="rating_reviews"></div>
                                <div>
                                    <h3 class="product-price">$'.$row['product_price'].'<del class="product-old-price">$990.00</del></h3>
                                    <span class="product-available">In Stock</span>
                                </div>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                <div class="product-options">
                                    <label>
                                        Size
                                        <select class="input-select" name="size">
                                            <option value="0">XS</option>
                                            <option value="1">S</option>
                                            <option value="2">M</option>
                                            <option value="3">L</option>
                                            <option value="4">XL</option>
                                            <option value="5">XXL</option>
                                            <option value="6">Free size</option>
                                        </select>
                                    </label>
                                    <label>
                                        Color
                                        <select class="input-select" name="color">
                                            <option value="0">Red</option>
                                            <option value="1">Blue</option>
                                            <option value="2">Orange</option>
                                            <option value="3">Green</option>
                                            <option value="4">Pink</option>
                                        </select>
                                    </label>
                                </div>
                                <div class="add-to-cart">
                                    <div class="qty-label">
                                        Qty
                                        <div class="input-number">
                                            <input type="number" name="qty" value="1">
                                            <span class="qty-up">+</span>
                                            <span class="qty-down">-</span>
                                        </div>
                                    </div>
                                    <div class="btn-group" style="margin-left: 25px; margin-top: 15px">
                                        <button class="add-to-cart-btn" pid="'.$row['product_id'].'" id="product"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                    </div>
                                    <div class="btn-group" style="margin-left: 25px; margin-top: 15px;">
                                        <form action="cart.php" method="POST">
                                            <input type="hidden" name="p" value="'.$row['product_id'].'">
                                            <input type="hidden" name="qty" value="1">
                                            <input type="hidden" name="size" value="0"> <!-- Default Size or handle dynamically -->
                                            <input type="hidden" name="color" value="0"> <!-- Default Color or handle dynamically -->
                                            <button type="submit" class="buy-now-btn"style="background-color:red;"><i class="fa fa-bolt"></i> buy now</button>
                                        </form>
                                    </div>
                                </div>
                                <ul class="product-btns">
                                    <li><a href="#" pid="'.$row['product_id'].'" id="wishlist"><i class="fa fa-heart-o"></i> add to wishlist</a></li>
                                </ul>
                                <ul class="product-links">
                                    <li>Category:</li>
                                    <li><a href="#">'.$row["cat_title"].'</a></li>
                                </ul>
                                <ul class="product-links">
                                    <li>Share:</li>
                                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                    <li><a href="#"><i class="fa fa-envelope"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        ';
                        $_SESSION['product_id'] = $row['product_id'];
                    }
                } 
            ?>        
            <div class="col-md-12">
                <div id="product-tab">
                    <!-- product tab nav -->
                    <ul class="tab-nav">
                        <li class="active"><a data-toggle="tab" href="#tab1">Description</a></li>
                        <li><a data-toggle="tab" href="#tab2">Details</a></li>
                        <?php
                            include 'db.php';
                            $product_id = $_GET['p'];
                            $product_query = "SELECT COUNT(*) AS count FROM reviews WHERE product_id='$product_id'";
                            $run_query = mysqli_query($con, $product_query);
                            $row = mysqli_fetch_array($run_query);
                            $reviews_count = $row["count"];
                            echo '<li><a data-toggle="tab" href="#tab3">Reviews ('.$reviews_count.')</a></li>';
                        ?>
                    </ul>
                    <!-- /product tab nav -->

                    <!-- product tab content -->
                    <div class="tab-content">
                        <!-- tab1  -->
                        <div id="tab1" class="tab-pane fade in active">
                            <div class="row">
                                <div class="col-md-12">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                            </div>
                        </div>
                        <!-- /tab1  -->

                        <!-- tab2  -->
                        <div id="tab2" class="tab-pane fade in">
                            <div class="row">
                                <div class="col-md-12">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                            </div>
                        </div>
                        <!-- /tab2  -->

                        <!-- tab3  -->
                        <div id="tab3" class="tab-pane fade in">
                            <div class="row">
                                <!-- Rating -->
                                <div id="review_action" pid='<?php echo"$product_id"; ?>'></div>
                                
                                <!-- Review Form -->
                                <div class="col-md-3 mainn">
                                    <div id="review-form">
                                        <form class="review-form" onsubmit="return false" id="review_form" required>
                                            <input class="input" type="text" name="name" placeholder="Your Name" required>
                                            <input class="input" type="email" name="email" placeholder="Your Email" required>
                                            <textarea class="input" name="review" placeholder="Your Review" required></textarea>
                                            <div class="input-rating">
                                                <span>Your Rating: </span>
                                                <div class="stars">
                                                    <input id="star5" name="rating" value="5" type="radio"><label for="star5"></label>
                                                    <input id="star4" name="rating" value="4" type="radio"><label for="star4"></label>
                                                    <input id="star3" name="rating" value="3" type="radio"><label for="star3"></label>
                                                    <input id="star2" name="rating" value="2" type="radio"><label for="star2"></label>
                                                    <input id="star1" name="rating" value="1" type="radio"><label for="star1"></label>
                                                </div>
                                            </div>
                                            <button class="primary-btn" type="submit">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /tab3  -->
                    </div>
                    <!-- /product tab content  -->
                </div>
            </div>
            <!-- /product tab -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->
<?php
include "newslettter.php";
include "footer.php";
?>
