<?php 
//Database Connection
include('../dbconfig.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Update Order Status</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
      <!--  <span class="d-none d-lg-block">NiceAdmin</span>-->
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->
        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/h.jpeg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">Harshitha Pingala</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Harshitha Pingala</h6>
              <span>Software Developer</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.php">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="../">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="index.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link " data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Products</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse show" data-bs-parent="#sidebar-nav">
          <li>
            <a href="insert-product.php" class="active">
              <i class="bi bi-circle"></i><span>Add Product</span>
            </a>
          </li>
          <li>
            <a href="display-product.php" class="active">
              <i class="bi bi-circle"></i><span>Display Products</span>
            </a>
          </li>
         <li>
            <a href="orders.php">
              <i class="bi bi-circle"></i><span>User Orders</span>
            </a>
          </li>
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Update Order Status</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Orders Form</li>
         <!-- <li class="breadcrumb-item active">Elements</li>-->
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
      <!--  <div class="col-lg-6">-->

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> Orders</h5>

              <!-- General Form Elements -->
              <form  method="POST" enctype="multipart/form-data" >

                 <?php
$orderid=$_GET['orderid'];
$ret=mysqli_query($con,"select * from pg where id='$orderid'");
while ($row=mysqli_fetch_array($ret)) {
?>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Product Id</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="productid" value="<?php  echo $row['productid'];?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Product Name</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="productname" value="<?php  echo $row['productname'];?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Product Quantity</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="productqty" value="<?php  echo $row['productqty'];?>" >
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Product Price</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="productprice" value="<?php  echo $row['productprice'];?>" >
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Total Amount</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="amount" value="<?php  echo $row['amount'];?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">User Id</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="userid" value="<?php  echo $row['userid'];?>">
                  </div>
                </div>
               
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">First Name</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="firstname" value="<?php  echo $row['firstname'];?>">
                  </div>
                </div>

                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Last Name</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="lastname" value="<?php  echo $row['lastname'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="email" value="<?php  echo $row['email'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Address</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="address" value="<?php  echo $row['address'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">City</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="city" value="<?php  echo $row['city'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Country</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="country" value="<?php  echo $row['country'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Zipcode</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="zipcode" value="<?php  echo $row['zipcode'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Phone number</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="tel" value="<?php  echo $row['tel'];?>">
                  </div>
                </div>
                 
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Payment Date</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="payment_date" value="<?php  echo $row['payment_date'];?>">
                  </div>
                </div>
                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Transaction Id</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="transaction_id" value="<?php  echo $row['transaction_id'];?>">
                  </div>
                </div>             
                
               <!-- <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Order Status</label>
                  <div class="col-sm-10">
                    <input class="form-control" type="text" name="status" required>
                  </div>
                </div>-->


                <div class="row mb-3">
  <label for="orderStatus" class="col-sm-2 col-form-label">Order Status</label>
  <div class="col-sm-10">
    <select class="form-control" name="status" id="status" required>
      <option value="">Select Order Status</option>
      <option value="Order Cancelled">Order Cancelled</option>
      <option value="Order Delivered">Order Delivered</option>
      <option value="Shipping Pending">Shipping Pending</option>
    </select>
  </div>
</div>


<?php 
}?>
                 <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Submit</label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="submit">Submit Form</button>
                  </div>
                </div>



                


              </form><!-- End General Form Elements -->

            </div>
          </div>
 </div>
    </section>

  </main>

  <?php 
//Databse Connection file

if(isset($_POST['submit']))
  {
    $orderid=$_GET['orderid'];

    $productid=$_POST['productid'];
    $productname=$_POST['productname'];
    $productqty=$_POST['productqty'];
    $productprice=$_POST['productprice'];
    $amount=$_POST['amount'];
    $userid=$_POST['userid'];
    $firstname=$_POST['firstname'];
    $lastname=$_POST['lastname'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $country=$_POST['country'];
    $zipcode=$_POST['zipcode'];
    $tel=$_POST['tel'];
    $payment_date=$_POST['payment_date'];
    $transaction_id=$_POST['transaction_id'];
    $status=$_POST['status'];
  //  $productstatus=$_POST['productstatus'];

$query= mysqli_query($con,"INSERT INTO orderstatus(productid,productname,productqty,productprice,amount,userid,firstname,lastname,email,address,city,country,zipcode,tel,payment_date,transaction_id,status) VALUES('$productid','$productname','$productqty','$productprice','$amount','$userid','$firstname','$lastname','$email','$address','$city','$country','$zipcode','$tel','$payment_date','$transaction_id','$status'); ");


if ($query) {
echo "<script>alert('You have successfully inserted the data');</script>";
//echo "<script type='text/javascript'> document.location ='forms-elements.php'; </script>";
} else{
echo "<script>alert('Something Went Wrong. Please try again');</script>";
}}

?>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
