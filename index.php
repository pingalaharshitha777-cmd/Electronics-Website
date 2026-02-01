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
						<li><a href="#"><i class="fa fa-map-marker"></i> Hyderabad</a></li>
					</ul>
					<ul class="header-links pull-right">
						<!--<li><a href="#">Welcome <?php // if(!empty($_SESSION['sess_user'])){ echo $_SESSION['sess_user'];} ?> </a></li>-->
					


						<?php if (!empty($_SESSION['sess_user'])) : ?>
   						 <li><a href="#">Welcome <?= htmlspecialchars($_SESSION['sess_user']); ?></a></li>
   						<li><a href="User/logout.php">Logout</a></li>
   						 <li><a href="User/userorders.php"><i class="fa fa-user-o"></i> User Orders</a></li>
						<?php else : ?>
    					<li><a href="User/signup.php"><i class="fa fa-user-o"></i> My Account</a></li>
						<?php endif; ?>


					<!--<li><a href="#"><?php// if (!empty($_SESSION['sess_user'])) { echo 'Welcome ' . htmlspecialchars($_SESSION['sess_user']); } ?></a></li>

						<li><a href="User/signup.php"><i class="fa fa-user-o"></i> My Account</a></li>


						<li><a href="User/userorders.php"><i class="fa fa-user-o"></i> User orders</a></li>-->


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
                        <div class="col-md-6">
                          
                        </div>
						<!-- /SEARCH BAR -->

						<!-- ACCOUNT -->
						<div class="col-md-3 clearfix">
							<div class="header-ctn">
								<!-- Wishlist -->
					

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

		<!-- SECTION -->
	
		<!-- /SECTION -->

<div class="section">
    <div class="container custom-gallery">

        <!-- Images -->
        <img src="./img/i2.jpg" class="gallery-img" alt="Laptop Collection" loading="lazy">
        <img src="./img/h7.jpg" class="gallery-img" alt="Laptop Collection" loading="lazy">
        <img src="./img/g7.jpg" class="gallery-img" alt="Laptop Collection" loading="lazy">
        <img src="./img/j10.jpg" class="gallery-img" alt="Laptop Collection" loading="lazy">
        <img src="./img/j8.jpg" class="gallery-img" alt="Laptop Collection" loading="lazy">
        <img src="./img/h1.jpg" class="gallery-img" alt="Laptop Collection" loading="lazy">

    </div>
</div>


<style>
.custom-gallery {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.gallery-img {
    width: 100%;
    height: auto;
    max-width: 375px;
    border-radius: 5px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

/* Optional hover effect */
.gallery-img:hover {
    transform: scale(1.03);
}

/* Responsive layouts */
@media (min-width: 992px) {
    .gallery-img {
        flex: 1 1 calc(33.333% - 20px); /* 3 per row with gap */
    }
}

@media (min-width: 768px) and (max-width: 991px) {
    .gallery-img {
        flex: 1 1 calc(45% - 20px); /* 2 per row */
    }
}

@media (max-width: 767px) {
    .gallery-img {
        flex: 1 1 100%; /* 1 per row */
    }
}
</style>

<!--<div class="section">
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <img src="./img/i2.jpg" width="375px" height="350px" style="border-radius: 5px" alt="Laptop Collection">
                <img src="./img/h7.jpg" width="375px" height="350px" style="border-radius: 5px" alt="Laptop Collection">
                <img src="./img/g7.jpg" width="375px" height="350px" style="border-radius: 5px" alt="Laptop Collection">
            </div>

        
            <div class="col col-md-12" style="margin-top: 30px;">
                <img src="./img/j10.jpg" width="375px" height="350px" style="border-radius: 5px" alt="Laptop Collection">
                <img src="./img/j8.jpg" width="375px" height="350px" style="border-radius: 5px" alt="Laptop Collection">
                <img src="./img/h1.jpg" width="375px" height="350px" style="border-radius: 5px" alt="Laptop Collection">
            </div>

        </div>
    </div>
</div>-->






<!--<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Electronics Slider</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .carousel-item img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }
        .carousel-caption {
            background: rgba(0, 0, 0, 0.6);
            padding: 15px;
            border-radius: 8px;
        }
        .carousel-caption h3 {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
        }
        .carousel-caption .cta-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background: #ff3b3b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }
        .carousel-caption .cta-btn:hover {
            background: #cc3030;
        }
    </style>
</head>
<body>

    <div id="electronicsSlider" class="carousel slide" data-bs-ride="carousel">
        
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#electronicsSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#electronicsSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#electronicsSlider" data-bs-slide-to="2"></button>
        </div>

      
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./img/d2.jpg" class="d-block w-100">
                <div class="carousel-caption">
                    <h3>Laptop Collection</h3>
                    <a href="#" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="./img/d5.jpg" class="d-block w-100" alt="Headphones Collection">
                <div class="carousel-caption">
                    <h3>Headphones Collection</h3>
                    <a href="#" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="./img/shop02.png" class="d-block w-100" alt="Cameras Collection">
                <div class="carousel-caption">
                    <h3>Cameras Collection</h3>
                    <a href="#" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

      
        <button class="carousel-control-prev" type="button" data-bs-target="#electronicsSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#electronicsSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>-->























    <div class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- section title -->
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">Trending Products</h3>
                </div>
            </div>
            <!-- /section title -->

            <!-- Products tab & slick -->
            <div class="col-md-12">
                <div class="row">
                    <div class="products-tabs">
                        <!-- tab -->
                        <div id="tab1" class="tab-pane active">
                            <div class="products-slick" data-nav="#slick-nav-1">
                                <?php
                                include("dbconnection.php");

                                function shortenString($string, $length = 30) {
                                    return (strlen($string) > $length) ? substr($string, 0, $length) . '..' : $string;
                                }

                                $query = mysqli_query($con, "SELECT * FROM productcrud");
                                while ($row = mysqli_fetch_array($query)) {
                                    echo '
                                    <div class="product">
                                        <div class="product-img">
                                            <img src="Admin/dashboard/profilepics/'.$row['imagefile'].'" alt="">
                                        </div>

                                        <div class="product-body">
                                            <p class="product-category">'.$row['Category'].'</p>
                                            <h3 class="product-name">'.shortenString($row['ProductName'], 30).'</h3>
                                            <h4 class="product-price"> ₹'.$row['Price'].'</h4>
                                            <div class="product-rating">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <div class="product-btns">


                                            <form method="POST" action="product-action.php" style="display: inline;">
        <input type="hidden" name="id" value="'.$row['ID'].'">
        <button type="submit" name="action" value="add_to_wishlist" style="border: none; background: none; cursor: pointer;">
            <i class="fa fa-heart-o"></i>
        </button>
    </form>

                                               
                                                <button class="quick-view"><a href="Admin/dashboard/profilepics/'.$row['imagefile'].'"><i class="fa fa-eye"></i></a></button>
                                            </div>
                                        </div>

                                        <div class="add-to-cart">
                                            <button class="add-to-cart-btn"><a href="product.php?pid='.$row['ID'].'"><i class="fa fa-shopping-cart"></i> add to cart</a></button>
                                        </div>
                                    </div>';
                                }
                                ?>
                            </div>

                            <div id="slick-nav-1" class="products-slick-nav"></div>
                        </div>
                        <!-- /tab -->
                    </div>
                </div>
            </div>
            <!-- /Products tab & slick -->
        </div>
    </div>
</div>

				

		<!-- SECTION -->
	<!--	<div class="section">
			
			<div class="container">
				
				<div class="row">

					

					
					<div class="col-md-12">
						<div class="row">
							<div class="products-tabs">
								
								<div id="tab2" class="tab-pane fade in active">
									<div class="products-slick" data-nav="#slick-nav-2">
										
										<div class="product">
											<div class="product-img">
												<img src="./img/product06.png" alt="">
												<div class="product-label">
													<span class="sale">-30%</span>
													<span class="new">NEW</span>
												</div>
											</div>
											<div class="product-body">
												<p class="product-category">Category</p>
												<h3 class="product-name"><a href="#">product name goes here</a></h3>
												<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
												<div class="product-rating">
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
												</div>
												<div class="product-btns">
													<button class="add-to-wishlist"><i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span></button>
													<button class="add-to-compare"><i class="fa fa-exchange"></i><span class="tooltipp">add to compare</span></button>
													<button class="quick-view"><i class="fa fa-eye"></i><span class="tooltipp">quick view</span></button>
												</div>
											</div>
											<div class="add-to-cart">
												<button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
											</div>
										</div>
										
										<div class="product">
											<div class="product-img">
												<img src="./img/product07.png" alt="">
												<div class="product-label">
													<span class="new">NEW</span>
												</div>
											</div>
											<div class="product-body">
												<p class="product-category">Category</p>
												<h3 class="product-name"><a href="#">product name goes here</a></h3>
												<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
												<div class="product-rating">
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star-o"></i>
												</div>
												<div class="product-btns">
													<button class="add-to-wishlist"><i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span></button>
													<button class="add-to-compare"><i class="fa fa-exchange"></i><span class="tooltipp">add to compare</span></button>
													<button class="quick-view"><i class="fa fa-eye"></i><span class="tooltipp">quick view</span></button>
												</div>
											</div>
											<div class="add-to-cart">
												<button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
											</div>
										</div>
									
										<div class="product">
											<div class="product-img">
												<img src="./img/product08.png" alt="">
												<div class="product-label">
													<span class="sale">-30%</span>
												</div>
											</div>
											<div class="product-body">
												<p class="product-category">Category</p>
												<h3 class="product-name"><a href="#">product name goes here</a></h3>
												<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
												<div class="product-rating">
												</div>
												<div class="product-btns">
													<button class="add-to-wishlist"><i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span></button>
													<button class="add-to-compare"><i class="fa fa-exchange"></i><span class="tooltipp">add to compare</span></button>
													<button class="quick-view"><i class="fa fa-eye"></i><span class="tooltipp">quick view</span></button>
												</div>
											</div>
											<div class="add-to-cart">
												<button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
											</div>
										</div>
										
										<div class="product">
											<div class="product-img">
												<img src="./img/product09.png" alt="">
											</div>
											<div class="product-body">
												<p class="product-category">Category</p>
												<h3 class="product-name"><a href="#">product name goes here</a></h3>
												<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
												<div class="product-rating">
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
												</div>
												<div class="product-btns">
													<button class="add-to-wishlist"><i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span></button>
													<button class="add-to-compare"><i class="fa fa-exchange"></i><span class="tooltipp">add to compare</span></button>
													<button class="quick-view"><i class="fa fa-eye"></i><span class="tooltipp">quick view</span></button>
												</div>
											</div>
											<div class="add-to-cart">
												<button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
											</div>
										</div>
									
										<div class="product">
											<div class="product-img">
												<img src="./img/product01.png" alt="">
											</div>
											<div class="product-body">
												<p class="product-category">Category</p>
												<h3 class="product-name"><a href="#">product name goes here</a></h3>
												<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
												<div class="product-rating">
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
													<i class="fa fa-star"></i>
												</div>
												<div class="product-btns">
													<button class="add-to-wishlist"><i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span></button>
													<button class="add-to-compare"><i class="fa fa-exchange"></i><span class="tooltipp">add to compare</span></button>
													<button class="quick-view"><i class="fa fa-eye"></i><span class="tooltipp">quick view</span></button>
												</div>
											</div>
											<div class="add-to-cart">
												<button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
											</div>
										</div>
										
									</div>
									<div id="slick-nav-2" class="products-slick-nav"></div>
								</div>
								
							</div>
						</div>
					</div>
					
				</div>
				
			</div>
			
		</div>-->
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
									
									<li><a href="laptops.php">Laptops</a></li>
									<li><a href="smartphones.php">Smartphones</a></li>
									<li><a href="cameras.php">Cameras</a></li>
									<li><a href="headphones.php">Headphones</a></li>
									<li><a href="store.php">All</a></li>
								</ul>
							</div>
						</div>

						<div class="clearfix visible-xs"></div>

					<!--	<div class="col-md-3 col-xs-6">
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
						</div>-->

					<!--	<div class="col-md-3 col-xs-6">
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
						</div>-->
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
