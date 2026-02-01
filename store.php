<?php
include "dbconnection.php";
$query = mysqli_query($con, "SELECT MIN(Price) as min_price, MAX(Price) as max_price FROM productcrud");
$row = mysqli_fetch_array($query);
$min = (int) $row["min_price"];
$max = (int) $row["max_price"];

session_start();
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		 <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		<title>Electronics Website</title>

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
 		<link rel="stylesheet" href="js/jquery-ui.css">

<style> /* Example styles for the checkbox */
/* Hide the default checkbox */
input[type="checkbox"] {
    display: none; /* Hide the default checkbox */
}

/* Style for the custom checkbox label */
.input-checkbox label {
    position: relative;
    display: inline-block;
    padding-left: 30px; /* Space for the custom checkbox */
    font-size: 16px;    /* Adjust font size */
    cursor: pointer;   /* Make the label clickable */
    line-height: 20px;  /* Align text with checkbox */
    color: #333;        /* Default text color */
}

/* Create the custom checkbox using the ::before pseudo-element */
.input-checkbox label::before {
    content: '';                  /* Empty content for the checkbox */
    position: absolute;           /* Position it inside the label */
    left: 0;                       /* Position it to the left */
    top: 0;                        /* Position it at the top */
    width: 20px;                   /* Width of the checkbox */
    height: 20px;                  /* Height of the checkbox */
    border: 2px solid #ccc;       /* Border for the checkbox */
    border-radius: 4px;           /* Rounded corners */
    background-color: #fff;       /* White background */
    transition: background-color 0.3s, border-color 0.3s; /* Smooth transition */
}

/* Style for checked state */
input[type="checkbox"]:checked + label::before {
    background-color: #FF0000;    /* Green background when checked */
    border-color: #FF0000;        /* Green border when checked */
}

/* Style for checked state label text */
input[type="checkbox"]:checked + label {
/*    color: #4CAF50;               /* Change label text color when checked */*/
}

/* Optional: Hover effect for better user experience */
.input-checkbox label:hover::before {
    background-color: #f1f1f1;    /* Light gray background on hover */
}

/* Optional: Active effect (when clicked) */
.input-checkbox label:active::before {
    background-color: #ddd;       /* Darker gray on click */
}

/* Optional: Checkmark icon inside the checkbox when checked */
input[type="checkbox"]:checked + label::after {
    content: '\2713'; /* Checkmark symbol */
    position: absolute;
    left: 5px;
    top: 1px;
    font-size: 16px;  /* Size of the checkmark */
    color: white;     /* Checkmark color */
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
						<li><a href="#"><i class="fa fa-phone"></i> (+91)9163939427</a></li>
						<li><a href="#"><i class="fa fa-envelope-o"></i> harshitha.pingala@gmail.com</a></li>
						<li><a href="#"><i class="fa fa-map-marker"></i> Hyderabad</a></li>
					</ul>
					<ul class="header-links pull-right">
				<!--		<li><a href="#"><i class="fa fa-dollar"></i> USD</a></li>
						<li><a href="#"><i class="fa fa-user-o"></i> My Account</a></li> -->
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
						<!-- /LOGO -->

						<!-- SEARCH BAR -->
						<div class="col-md-6">
							<div class="header-search">
								<form>
									<!--<select class="input-select">
										<option value="0">All Categories</option>
										<option value="1">Category 01</option>
										<option value="1">Category 02</option>
									</select>-->
									<input id="searchKeyword" type="text" class="input" placeholder="Search here">
									<!--<button class="search-btn">Search</button>-->
								</form>
							</div>
						</div>
						<!-- /SEARCH BAR -->

						<!-- ACCOUNT -->
						<div class="col-md-3 clearfix">
							<div class="header-ctn">
								<!-- Wishlist -->
								<!--<div>
									<a href="#">
										<i class="fa fa-heart-o"></i>
										<span>Your Wishlist</span>
										<div class="qty">2</div>
									</a>
								</div>-->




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


								<!-- /Wishlist -->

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
									<!--	<div class="qty">3</div>
									</a>
									<div class="cart-dropdown">
										<div class="cart-list">
											<div class="product-widget">
												<div class="product-img">
													<img src="./img/product01.png" alt="">
												</div>
												<div class="product-body">
													<h3 class="product-name"><a href="#">product name goes here</a></h3>
													<h4 class="product-price"><span class="qty">1x</span>$980.00</h4>
												</div>
												<button class="delete"><i class="fa fa-close"></i></button>
											</div>

											<div class="product-widget">
												<div class="product-img">
													<img src="./img/product02.png" alt="">
												</div>
												<div class="product-body">
													<h3 class="product-name"><a href="#">product name goes here</a></h3>
													<h4 class="product-price"><span class="qty">3x</span>$980.00</h4>
												</div>
												<button class="delete"><i class="fa fa-close"></i></button>
											</div>
										</div>
										<div class="cart-summary">
											<small>3 Item(s) selected</small>
											<h5>SUBTOTAL: $2940.00</h5>
										</div>
										<div class="cart-btns">
											<a href="#">View Cart</a>
											<a href="#">Checkout  <i class="fa fa-arrow-circle-right"></i></a>
										</div>
									</div>
								</div>-->
								<!-- /Cart -->

								<!-- Menu Toogle -->
								<!--<div class="menu-toggle">
									<a href="#">
										<i class="fa fa-bars"></i>
										<span>Menu</span>
									</a>
								</div>-->
								<!-- /Menu Toogle -->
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
			
			<div class="container">
				
				<div class="row">
					<div class="col-md-12">
						<!--<ul class="breadcrumb-tree">
							<li><a href="#">Home</a></li>
							<li><a href="#">All Categories</a></li>
							<li><a href="#">Accessories</a></li>
							<li class="active">Headphones (227,490 Results)</li>
						</ul>-->
					</div>
				</div>
			
			</div>
			
		</div>
		<!-- /BREADCRUMB -->

		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- ASIDE -->
					<div id="aside" class="col-md-3">
						<!-- aside Widget -->
						<div class="aside">
							<h3 class="aside-title">Categories</h3>
							<div class="checkbox-filter">
												<?php
                                                    $query_1 = mysqli_query($con, "SELECT DISTINCT(Category) FROM productcrud ORDER BY Category ASC");
                                                    while ($row_1 = mysqli_fetch_array($query_1)) {
                                                        echo '<div class="input-checkbox">
                                                            <input type="checkbox" data-filter="category" value="' . $row_1["Category"] . '" id="category' . $row_1["Category"] . '" />
                                                            <label for="category' . $row_1["Category"] . '">
                                                                ' . $row_1["Category"] . '
                                                            </label>
                                                        </div>';
                                                    }
                                                ?>

								
							</div>
						</div>
						<!-- /aside Widget -->

						<!-- aside Widget -->
						
						<div class="aside">
        					<h3 class="aside-title">Price</h3>
        					<div class="pt-0 card-body">
                                <div class="price-slider">
                                	<div id="price_range"></div>
                                    <input autocomplete="off" type="hidden" id="price-min" value="<?php echo $min; ?>" />
                                    <input autocomplete="off" type="hidden" id="price-max" value="<?php echo $max; ?>" />
                                    <p id="price_text">₹<?php echo $min; ?> - ₹<?php echo $max; ?></p>
                                </div>
                            </div>

   						</div>
						<!-- aside Widget -->
						<div class="aside">
							<h3 class="aside-title">Brand</h3>
							<div class="checkbox-filter">
								
									<?php
                                                    $query = mysqli_query($con, "SELECT DISTINCT(Brand) FROM productcrud ORDER BY Brand ASC ");
                                                    while ($row = mysqli_fetch_array($query)) {
                                                        echo '<div class="input-checkbox">
                                                            <input data-filter="brand" type="checkbox" value="' . $row["Brand"] . '" id="brand' . $row["Brand"] . '" />
                                                            <label for="brand' . $row["Brand"] . '">
                                                                ' . $row["Brand"] . '
                                                            </label>
                                                        </div>';
                                                    }
                                                    ?>
								
								
							</div>
						</div>
						<!-- /aside Widget -->

						<!-- aside Widget -->
						<!--<div class="aside">
							<h3 class="aside-title">Top selling</h3>
							<div class="product-widget">
								<div class="product-img">
									<img src="./img/product01.png" alt="">
								</div>
								<div class="product-body">
									<p class="product-category">Category</p>
									<h3 class="product-name"><a href="#">product name goes here</a></h3>
									<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
								</div>
							</div>

							<div class="product-widget">
								<div class="product-img">
									<img src="./img/product02.png" alt="">
								</div>
								<div class="product-body">
									<p class="product-category">Category</p>
									<h3 class="product-name"><a href="#">product name goes here</a></h3>
									<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
								</div>
							</div>

							<div class="product-widget">
								<div class="product-img">
									<img src="./img/product03.png" alt="">
								</div>
								<div class="product-body">
									<p class="product-category">Category</p>
									<h3 class="product-name"><a href="#">product name goes here</a></h3>
									<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
								</div>
							</div>
						</div>-->
						<!-- /aside Widget -->
					</div>
					<!-- /ASIDE -->

					<!-- STORE -->
					<div id="store" class="col-md-9">
						<!-- store top filter -->
						<!--<div class="store-filter clearfix">
							<div class="store-sort">
								<label>
									Sort By:
									<select class="input-select">
										<option value="0">Popular</option>
										<option value="1">Position</option>
									</select>
								</label>

								<label>
									Show:
									<select class="input-select">
										<option value="0">20</option>
										<option value="1">50</option>
									</select>
								</label>
							</div>
							<ul class="store-grid">
								<li class="active"><i class="fa fa-th"></i></li>
								<li><a href="#"><i class="fa fa-th-list"></i></a></li>
							</ul>
						</div>-->
						<!-- /store top filter -->

						<!-- store products -->
						<div class="row">
							
							<div id="productsContainer" class="row g-1">

                            </div>
                            
						</div>
						<!-- /store products -->

						<!-- store bottom filter -->
						<div id="pagination">

                            </div>
						
						<!-- /store bottom filter -->
					</div>
					<!-- /STORE -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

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
									<li><a href="#"><i class="fa fa-map-marker"></i>Hyderabad</a></li>
									<li><a href="#"><i class="fa fa-phone"></i>(+91)9163939427</a></li>
									<li><a href="#"><i class="fa fa-envelope-o"></i>harshitha.pingala@gmail.com</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Categories</h3>
								<ul class="footer-links">
									
									<li><a href="laptops.php">Laptops</a></li>
									<li><a href="smartphones.php">Smartphones</a></li>
									<li><a href="cameras.php">Cameras</a></li>
									<li><a href="headphones.php">Headphones</a></li>
									<li><a href="store.php">All</a></li>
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

			
		</footer>
		<!-- /FOOTER -->

		<!-- jQuery Plugins -->
		<script src="js/jquery.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/slick.min.js"></script>
		<!-- <script src="js/nouislider.min.js"></script> -->
		<script src="js/jquery.zoom.min.js"></script>
		<!-- <script src="js/main.js"></script> -->
		
<script src="js/jquery-ui.js"></script>
<script src="js/script.js"></script>
	</body>
</html>
