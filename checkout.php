<?php 

session_start();
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		 <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		<title>Electro - HTML Ecommerce Template</title>

 		<!-- Google font -->
 		<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">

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

		<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->

    </head>
	<body>
		<!-- HEADER -->
		<header>
			<!-- TOP HEADER -->
			<div id="top-header">
				<div class="container">
					<ul class="header-links pull-left">
						<li><a href="#"><i class="fa fa-phone"></i> +919163939427</a></li>
						<li><a href="#"><i class="fa fa-envelope-o"></i> harshitha.pingala@gmail.com</a></li>
						<li><a href="#"><i class="fa fa-map-marker"></i> Hyderabad</a></li>
					</ul>
					<ul class="header-links pull-right">
						<!--<li><a href="#"><i class="fa fa-dollar"></i> USD</a></li>-->
						<!--<li><a href="#"><i class="fa fa-user-o"></i> My Account</a></li>-->
					</ul>
				</div>
			</div>
			<!-- /TOP HEADER -->

			<!-- MAIN HEADER -->
			<div id="header">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<!-- LOGO -->
						<div class="col-md-3">
							<div class="header-logo">
								<a href="#" class="logo">
									<img src="./img/logo.png" alt="">
								</a>
							</div>
						</div>


						 <div class="col-md-6">
                          
                        </div>
						<!-- /LOGO -->

						<!-- SEARCH BAR -->
					<!--	<div class="col-md-6">
							<div class="header-search">
								<form>
									<select class="input-select">
										<option value="0">All Categories</option>
										<option value="1">Category 01</option>
										<option value="1">Category 02</option>
									</select>
									<input class="input" placeholder="Search here">
									<button class="search-btn">Search</button>
								</form>
							</div>
						</div>-->
						<!-- /SEARCH BAR -->

						<!-- ACCOUNT -->
						<div class="col-md-3 clearfix">
							<div class="header-ctn">
								<!-- Wishlist -->
							<!--	<div>
									<a href="#">
										<i class="fa fa-heart-o"></i>
										<span>Your Wishlist</span>
										<div class="qty">2</div>
									</a>
								</div>-->
								<!-- /Wishlist -->

<div class="dropdown">
    <a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
        <i class="fa fa-heart-o"></i>
        <span>Your Wishlist</span>

        <?php 
        $wishlist_count = 0;
        if (!empty($_SESSION["wishlist_item"])) {
            foreach ($_SESSION["wishlist_item"] as $item) {
                if ($item["userid"] == $_SESSION["user_id"]) {
                    $wishlist_count += $item["quantity"];
                }
            }
        }
        ?>
        <div class="qty"><?php echo (!empty($_SESSION['sess_user']) ? $wishlist_count : 0); ?></div>
    </a>

    <?php if (!empty($_SESSION["wishlist_item"])): ?>
        <div class="cart-dropdown">
            <div class="cart-list">
                <?php 
                $total = 0;
                foreach ($_SESSION["wishlist_item"] as $item):
                    if ($item["userid"] == $_SESSION["user_id"]):
                        $total += $item["Price"] * $item["quantity"];
                ?>
                <div class="product-widget">
                    <div class="product-img">
                        <img src="Admin/dashboard/profilepics/<?php echo $item["imagefile"]; ?>" alt="">
                    </div>
                    <div class="product-body">
                        <h3 class="product-name"><a href="#"><?php echo $item["ProductName"]; ?></a></h3>
                        <h4 class="product-price"><span class="qty"><?php echo $item["quantity"]; ?></span><?php echo $item["Price"]; ?></h4>
                    </div>
                    <form method="POST" action="product-action.php">
                        <input type="hidden" name="action" value="remove_from_wishlist">
                        <input type="hidden" name="id" value="<?php echo $item['ID']; ?>">
                        <button class="delete" type="submit"><i class="fa fa-close"></i></button>
                    </form>
                </div>
                <?php endif; endforeach; ?>
            </div>

            <div class="cart-summary">
                <h5>TOTAL: <?php echo (!empty($_SESSION['sess_user']) ? $total : 0); ?></h5>
            </div>

            <div class="cart-btns">
                <a href="store.php">Shopping</a>
                <a href="checkout.php">Checkout <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    <?php endif; ?>
</div>


                            	




								<!-- Cart -->
							<div class="dropdown">
    <a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
        <i class="fa fa-shopping-cart"></i>
        <span>Your Cart</span>

        <?php 
        $cart_count = 0;
        if (!empty($_SESSION["cart_item"])) {
            foreach ($_SESSION["cart_item"] as $item) {
                if ($item["userid"] == $_SESSION["user_id"]) {
                    $cart_count += $item["quantity"];
                }
            }
        }
        ?>
        <div class="qty"><?php echo (!empty($_SESSION['sess_user']) ? $cart_count : 0); ?></div>
    </a>

    <?php if (!empty($_SESSION["cart_item"])): ?>
        <div class="cart-dropdown">
            <div class="cart-list">
                <?php 
                $total = 0;
                foreach ($_SESSION["cart_item"] as $item):
                    if ($item["userid"] == $_SESSION["user_id"]):
                        $total += $item["Price"] * $item["quantity"];
                ?>
                <div class="product-widget">
                    <div class="product-img">
                        <img src="Admin/dashboard/profilepics/<?php echo $item["imagefile"]; ?>" alt="">
                    </div>
                    <div class="product-body">
                        <h3 class="product-name"><a href="#"><?php echo $item["ProductName"]; ?></a></h3>
                        <h4 class="product-price"><span class="qty"><?php echo $item["quantity"]; ?></span><?php echo $item["Price"]; ?></h4>
                    </div>
                    <button class="delete" type="button" onclick="window.location='product-action.php?action=remove&id=<?php echo $item['ID']; ?>';">
                        <i class="fa fa-close"></i>
                    </button>
                </div>
                <?php endif; endforeach; ?>
            </div>

            <div class="cart-summary">
                <h5>TOTAL: <?php echo (!empty($_SESSION['sess_user']) ? $total : 0); ?></h5>
            </div>

            <div class="cart-btns">
                <a href="store.php">Shopping</a>
                <a href="checkout.php">Checkout <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    <?php endif; ?>
</div>


							
							</div>
						</div>
						<!-- /ACCOUNT -->
					</div>
					<!-- row -->
				</div>
				<!-- container -->
			</div>
			<!-- /MAIN HEADER -->
		</header>
		<!-- /HEADER -->

		<!-- NAVIGATION -->
		<nav id="navigation">
			<!-- container -->
			<div class="container">
				<!-- responsive-nav -->
				<div id="responsive-nav">
					<!-- NAV -->
					<ul class="main-nav nav navbar-nav">
						<li class="active"><a href="index.php">Home</a></li>
						<li><a href="laptops.php">Laptops</a></li>
						<li><a href="smartphones.php">Smartphones</a></li>
						<li><a href="cameras.php">Cameras</a></li>
						<li><a href="headphones.php">Headphones</a></li>
						<li><a href="store.php">All</a></li>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->

		<!-- BREADCRUMB -->
		<div id="breadcrumb" class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<h3 class="breadcrumb-header">Checkout</h3>
						<ul class="breadcrumb-tree">
							<li><a href="#">Home</a></li>
							<li class="active">Checkout</li>
						</ul>
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /BREADCRUMB -->

		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->

				
				<div class="row">

					<div class="col-md-7">
						<!-- Billing Details -->
					<!--	<form class="floating-form" action="billing.php" method="POST">-->
						<form class="floating-form" action="phonepe/index.php" method="POST">
						
						<div class="billing-details">
							<div class="section-title">
								<h3 class="title">Billing address</h3>
							</div>
							<div class="form-group">
								<input class="input" type="text" name="firstname" placeholder="First Name" required>
							</div>
							<div class="form-group">
								<input class="input" type="text" name="lastname" placeholder="Last Name" required>
							</div>
							<div class="form-group">
								<input class="input" type="email" name="email" placeholder="Email" required>
							</div>
							<div class="form-group">
								<input class="input" type="text" name="address" placeholder="Address" required>
							</div>
							<div class="form-group">
								<input class="input" type="text" name="city" placeholder="City" required>
							</div>
							<div class="form-group">
								<input class="input" type="text" name="country" placeholder="Country" required>
							</div>
							<div class="form-group">
								<input class="input" type="text" name="zipcode" placeholder="ZIP Code" required>
							</div>
							<div class="form-group">
								<input class="input" type="tel" name="tel" placeholder="Telephone" required>
							</div>
							<!--<div class="form-group">
		<button class="btn btn-primary" type="submit" name="submit1" value="Save Details" formaction="billing.php">Save Details</button>
									</div>-->
							<!--<div class="form-group">
								<div class="input-checkbox">
									<input type="checkbox" id="create-account">
									<label for="create-account">
										<span></span>
										Create Account?
									</label>
									<div class="caption">
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt.</p>
										<input class="input" type="password" name="password" placeholder="Enter Your Password">
									</div>
								</div>
							</div>-->
						</div>
						<!-- /Billing Details -->
					<!--</form>-->

						<!-- Shiping Details -->
					<!--	<form class="floating-form" action="shipping.php" method="POST">
						<div class="shiping-details">
							<div class="section-title">
								<h3 class="title">Shipping address</h3>
							</div>
							<div class="input-checkbox">
								<input type="checkbox" id="shiping-address">
								<label for="shiping-address">
									<span></span>
									Ship to a different address?
								</label>
								<div class="caption">
									<div class="form-group">
										<input class="input" type="text" name="firstname" placeholder="First Name">
									</div>
									<div class="form-group">
										<input class="input" type="text" name="lastname" placeholder="Last Name">
									</div>
									<div class="form-group">
										<input class="input" type="email" name="email" placeholder="Email">
									</div>
									<div class="form-group">
										<input class="input" type="text" name="address" placeholder="Address">
									</div>
									<div class="form-group">
										<input class="input" type="text" name="city" placeholder="City">
									</div>
									<div class="form-group">
										<input class="input" type="text" name="country" placeholder="Country">
									</div>
									<div class="form-group">
										<input class="input" type="text" name="zipcode" placeholder="ZIP Code">
									</div>
									<div class="form-group">
										<input class="input" type="tel" name="tel" placeholder="Telephone">
									</div>
			<button class="btn btn-primary" type="submit" name="submit2" value="Save Details" formaction="shipping.php">Save Details</button>
								</div>
							</div>
						</div>
					</form>-->
						<!-- /Shiping Details -->

						<!-- Order notes -->
					<!--	<div class="order-notes">
							<textarea class="input" placeholder="Order Notes"></textarea>
						</div>-->
						<!-- /Order notes -->
					</div>

					<!-- Order Details -->



					<div class="col-md-5 order-details">
						<div class="section-title text-center">
							<h3 class="title">Your Order</h3>
						</div>
						<div class="order-summary">
							<div class="order-col">
								<div><strong>PRODUCT</strong></div>
								<div><strong>TOTAL</strong></div>
							</div>

							<div class="order-products">
								<!--<div class="order-col">-->

	<?php 

    if(!empty($_SESSION["cart_item"])){
        $item_total=0;

      				$total=0;
                            foreach($_SESSION["cart_item"] as $item){

                            	$itemcost=$item["Price"]*$item["quantity"];

                            	$total+=$item["Price"]*$item["quantity"];

                            	$pn=$item["ProductName"];

                            	$words = explode(" ", $pn);
								$first = join(" ", array_slice($words, 0, 2));
								//$rest = join(" ", array_slice($words, 5));

                            	//$pnf= substr($pn,0,30);
                                ?>

                              <!--  <div class="order-products">-->
								<div class="order-col">

									<div><?php echo $item["quantity"];?> x <?php echo $first;?></div>
									<div><?php echo $itemcost;?></div>
								</div>
								<!--<div class="order-col">
									<div>2x Product Name Goes Here</div>
									<div>$980.00</div>
								</div>-->
								<?php }}
else
	$total=0;
								?>
							</div>
							<div class="order-col">
								<div>Shipping</div>
								<div><strong>FREE</strong></div>
							</div>
							<div class="order-col">
								<div><strong>TOTAL</strong></div>


								<input type="hidden" name="total" value='<?php echo $total?>'>

								<div><strong class="order-total"><?php echo $total;?></strong></div>
							</div>
						</div>
						<!--<div class="payment-method">
							<div class="input-radio">
								<input type="radio" name="payment" id="payment-1">
								<label for="payment-1">
									<span></span>
									Direct Bank Transfer
								</label>
								<div class="caption">
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
								</div>
							</div>
							<div class="input-radio">
								<input type="radio" name="payment" id="payment-2">
								<label for="payment-2">
									<span></span>
									Cheque Payment
								</label>
								<div class="caption">
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
								</div>
							</div>
							<div class="input-radio">
								<input type="radio" name="payment" id="payment-3">
								<label for="payment-3">
									<span></span>
									Paypal System
								</label>
								<div class="caption">
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
								</div>
							</div>
						</div>-->
						<!--<div class="input-checkbox">
							<input type="checkbox" id="terms">
							<label for="terms">
								<span></span>
								I've read and accept the <a href="#">terms & conditions</a>
							</label>
						</div>-->
						<button class="primary-btn order-submit" type="submit" name="submit">Place order</button>
						<!--<a href="DETAILS-PHONE PAY/index.php" class="primary-btn order-submit">Place order</a>-->
					</div>
					<!-- /Order Details -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>

	</form>
		<!-- /SECTION -->

		<!-- NEWSLETTER -->
		<div id="newsletter" class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<div class="newsletter">
							<p>Sign Up for the <strong>NEWSLETTER</strong></p>
							<form>
								<input class="input" type="email" placeholder="Enter Your Email">
								<button class="newsletter-btn"><i class="fa fa-envelope"></i> Subscribe</button>
							</form>
							<ul class="newsletter-follow">
								<li>
									<a href="#"><i class="fa fa-facebook"></i></a>
								</li>
								<li>
									<a href="#"><i class="fa fa-twitter"></i></a>
								</li>
								<li>
									<a href="#"><i class="fa fa-instagram"></i></a>
								</li>
								<li>
									<a href="#"><i class="fa fa-pinterest"></i></a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /NEWSLETTER -->

		<!-- FOOTER -->
		<footer id="footer">
			<!-- top footer -->
			<div class="section">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">About Us</h3>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut.</p>
								<ul class="footer-links">
									<li><a href="#"><i class="fa fa-map-marker"></i>1734 Stonecoal Road</a></li>
									<li><a href="#"><i class="fa fa-phone"></i>+021-95-51-84</a></li>
									<li><a href="#"><i class="fa fa-envelope-o"></i>email@email.com</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Categories</h3>
								<ul class="footer-links">
									<li><a href="#">Hot deals</a></li>
									<li><a href="#">Laptops</a></li>
									<li><a href="#">Smartphones</a></li>
									<li><a href="#">Cameras</a></li>
									<li><a href="#">Accessories</a></li>
								</ul>
							</div>
						</div>

						<div class="clearfix visible-xs"></div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Information</h3>
								<ul class="footer-links">
									<li><a href="#">About Us</a></li>
									<li><a href="#">Contact Us</a></li>
									<li><a href="#">Privacy Policy</a></li>
									<li><a href="#">Orders and Returns</a></li>
									<li><a href="#">Terms & Conditions</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Service</h3>
								<ul class="footer-links">
									<li><a href="#">My Account</a></li>
									<li><a href="#">View Cart</a></li>
									<li><a href="#">Wishlist</a></li>
									<li><a href="#">Track My Order</a></li>
									<li><a href="#">Help</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /top footer -->

			<!-- bottom footer -->
			<div id="bottom-footer" class="section">
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-12 text-center">
							<ul class="footer-payments">
								<li><a href="#"><i class="fa fa-cc-visa"></i></a></li>
								<li><a href="#"><i class="fa fa-credit-card"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-paypal"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-mastercard"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-discover"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-amex"></i></a></li>
							</ul>
							<span class="copyright">
								 <a target="_blank" href="https://www.templateshub.net">Templates Hub</a>
							</span>
						</div>
					</div>
						<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /bottom footer -->
		</footer>
		<!-- /FOOTER -->

		<!-- jQuery Plugins -->
		<script src="js/jquery.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/slick.min.js"></script>
		<script src="js/nouislider.min.js"></script>
		<script src="js/jquery.zoom.min.js"></script>
		<script src="js/main.js"></script>

	</body>
</html>
