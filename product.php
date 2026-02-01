<?php
include("dbconnection.php");
?>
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
						<li><a href="#"><i class="fa fa-phone"></i> (+91)9163939427</a></li>
						<li><a href="#"><i class="fa fa-envelope-o"></i> harshitha.pingala@gmail.com</a></li>
						<li><a href="#"><i class="fa fa-map-marker"></i> Kondapur, Hyderabad</a></li>
					</ul>
					<ul class="header-links pull-right">
					<!--	<li><a href="#"><i class="fa fa-dollar"></i> USD</a></li>
						<li><a href="#"><i class="fa fa-user-o"></i> My Account</a></li>-->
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
									<select class="input-select">
										<option value="0">All Categories</option>
										<option value="1">Category 01</option>
										<option value="1">Category 02</option>
									</select>
									<input class="input" placeholder="Search here">
									<button class="search-btn">Search</button>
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
						<li><a href="#">Laptops</a></li>
						<li><a href="#">Smartphones</a></li>
						<li><a href="#">Cameras</a></li>
						<li><a href="#">Headphones</a></li>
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
						<ul class="breadcrumb-tree">
							<li><a href="#">Home</a></li>
							<li><a href="#">All Categories</a></li>
							<li><a href="#">Product</a></li>
							<!--<li><a href="#">Headphones</a></li>
							<li class="active">Product name goes here</li>-->
						</ul>
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /BREADCRUMB -->

		<!-- SECTION -->



			<?php
    $ppid=$_GET['pid'];
    $ret=mysqli_query($con,"select * from productcrud where ID='$ppid'");
    $row=mysqli_num_rows($ret);
    if($row>0)
    {
        while($row=mysqli_fetch_array($ret)){
            ?>
          <!-- <form method="post" action="product-action.php?action=add&id=<?php //echo $row['ID'];?>">-->

           	<form method="post" action="product-action.php">
           <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">


		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- Product main img -->
					<div class="col-md-5 col-md-push-2">
						<div id="product-main-img">
							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile'];?>" alt="">
							</div>

							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile1'];?>" alt="">
							</div>

							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile2'];?>" alt="">
							</div>

							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile3'];?>" alt="">
							</div>
						</div>
					</div>
					<!-- /Product main img -->

					<!-- Product thumb imgs -->
					<div class="col-md-2  col-md-pull-5">
						<div id="product-imgs">
							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile'];?>" alt="">
							</div>
							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile1'];?>" alt="">
							</div>

							<div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile2'];?>" alt="">
							</div>
                             <div class="product-preview">
								<img src="Admin/dashboard/profilepics/<?php echo $row['imagefile3'];?>" alt="">
							</div>
							<!--<div class="product-preview">
								<img src="./img/product06.png" alt="">
							</div>-->

							<!--<div class="product-preview">
								<img src="./img/product08.png" alt="">
							</div>-->
						</div>
					</div>
					<!-- /Product thumb imgs -->

					<!-- Product details -->
					<div class="col-md-5">
						<div class="product-details">
							<h2 class="product-name"><?php echo $row['ProductName'];?></h2>
							<div>
								<div class="product-rating">
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<!--<i class="fa fa-star-o"></i>-->
								</div>
								<!--<a class="review-link" href="#">10 Review(s) | Add your review</a>-->
							</div>
							<div>
								<h3 class="product-price">Rs. <?php echo $row['Price'];?></h3>
								<span class="product-available">In Stock</span>
							</div>
							<p><?php echo $row['description'];?></p>

							<div class="add-to-cart">
								<div class="qty-label">
									Qty
									<div class="input-number">
										<input type="number" value="1" name="quantity">
										<span class="qty-up">+</span>
										<span class="qty-down">-</span>
									</div>
								</div>
								<!--<button class="add-to-cart-btn" type="submit" value="Add to Cart"   ><i class="fa fa-shopping-cart"></i> add to cart</button>-->

<button class="add-to-cart-btn" type="submit" name="action" value="add_to_cart"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
								

							</div>

					<ul class="product-btns">


					<!--	<li> <button type="submit" name="action" value="add_to_wishlist"><i class="fa fa-heart-o"></i></button></li>-->

						<!--<li><button type="submit" name="action" value="add_to_wishlist" class="fa fa-heart-o">Add to Wishlist</button></li>-->
						<!--	<li><i class="fa fa-heart-o" type="submit" name="action" value="add_to_wishlist"></i></li>-->
								
								<!--<li><a href="#"><i class="fa fa-heart-o"></i></a></li>-->


					<li>
    <!--<form method="POST" action="product-action.php" style="display: inline;">
        <input type="hidden" name="id" value="<?php //echo $row['ID']; ?>">-->
        <button type="submit" name="action" value="add_to_wishlist" style="border: none; background: none; cursor: pointer;">
            <i class="fa fa-heart-o"></i>
        </button>
 <!--   </form>-->
</li>


							</ul>

							<ul class="product-links">
								<li>Category:</li>
								<li><a href="#">Headphones</a></li>
								<!--<li><a href="#">Accessories</a></li>-->
							</ul>

						

						</div>
					</div>
					<?php }}?>
					
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->
	</form>









































		
		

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
								<!--<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut.</p>-->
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
									<li><a href="#">Hot deals</a></li>
									<li><a href="#">Laptops</a></li>
									<li><a href="#">Smartphones</a></li>
									<li><a href="#">Cameras</a></li>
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
		<script src="js/nouislider.min.js"></script>
		<script src="js/jquery.zoom.min.js"></script>
		<script src="js/main.js"></script>

	</body>
</html>
