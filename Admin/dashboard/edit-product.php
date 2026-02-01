<?php 
//Database Connection
include('../dbconfig.php');
if(isset($_POST['submit']))
  {
    $eid=$_GET['editid'];
    //Getting Post Values
    $pname=$_POST['pname'];
    $cname=$_POST['cname'];
    $storagecapacity=$_POST['storagecapacity'];
    $description=$_POST['description'];
    $price=$_POST['price'];
    $brand=$_POST['brand'];
    $productstatus=$_POST['productstatus'];
    $stock=$_POST['stock'];

    //Query for data updation
     $query=mysqli_query($con, "update  productcrud set ProductName='$pname',Category='$cname', storagecapacity='$storagecapacity', description='$description', Price='$price', Brand='$brand',productstatus='$productstatus',stock='$stock' where ID='$eid'");
     
    if ($query) {
    echo "<script>alert('You have successfully update the data');</script>";
    echo "<script type='text/javascript'> document.location ='display-product.php'; </script>";
  }
  else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
}
?>
<?php
 include('../dbconfig.php');
 if(isset($_POST['SUBMIT1']))
 {
  $eid=$_GET['editid'];
  $oldppic=$_POST['oldpic'];
  $ppic1="profilepics/".$oldppic; 

  $newpicture=$_FILES["newpic"]["name"];
  $extension=substr($newpicture,strlen($newpicture)-4,strlen($newpicture));
  $allowed_extensions=array(".jpg",".jpeg",".png",".gif");

  if(!in_array($extension, $allowed_extensions))
  {
    echo "<script>alert('Invalid format.');</script>";
  }
  else
  {
    //$imgnewfile=$newpicture;
    $imgnewfile=md5($newpicture).time().$extension;
    move_uploaded_file($_FILES['newpic']['tmp_name'], "profilepics/".$imgnewfile);
    $query=mysqli_query($con,"update productcrud set imagefile='$imgnewfile' where ID='$eid'");

    if($query)
    {
      unlink($ppic1);
      echo "<script>alert('Profile pic updated successfully');</script>";
    }
    else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
  }
 }
?>

<?php
 include('../dbconfig.php');
 if(isset($_POST['SUBMIT2']))
 {
  $eid=$_GET['editid'];
  $oldppic1=$_POST['oldpic1'];
  $ppic11="profilepics/".$oldppic1; 

  $newpicture1=$_FILES["newpic1"]["name"];
  echo $newpicture1;
  $extension=substr($newpicture1,strlen($newpicture1)-4,strlen($newpicture1));
  $allowed_extensions=array(".jpg",".jpeg",".png",".gif");

  if(!in_array($extension, $allowed_extensions))
  {
    echo "<script>alert('Invalid format.');</script>";
  }
  else
  {
   // $imgnewfile1=$newpicture1;
    $imgnewfile1=md5($newpicture1).time().$extension;
    move_uploaded_file($_FILES['newpic1']['tmp_name'], "profilepics/".$imgnewfile1);
    $query=mysqli_query($con,"update productcrud set imagefile1='$imgnewfile1' where ID='$eid'");

    if($query)
    {
      unlink($ppic11);
      echo "<script>alert('Profile pic updated successfully');</script>";
    }
    else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
  }
 }
?>

<?php
 include('../dbconfig.php');
 if(isset($_POST['SUBMIT3']))
 {
  $eid=$_GET['editid'];
  $oldppic2=$_POST['oldpic2'];
  $ppic12="profilepics/".$oldppic2; 

  $newpicture2=$_FILES["newpic2"]["name"];
  echo $newpicture2;
  $extension=substr($newpicture2,strlen($newpicture2)-4,strlen($newpicture2));
  $allowed_extensions=array(".jpg",".jpeg",".png",".gif");

  if(!in_array($extension, $allowed_extensions))
  {
    echo "<script>alert('Invalid format.');</script>";
  }
  else
  {
    //$imgnewfile2=$newpicture2;
    $imgnewfile2=md5($newpicture2).time().$extension;
    move_uploaded_file($_FILES['newpic2']['tmp_name'], "profilepics/".$imgnewfile2);
    $query=mysqli_query($con,"update productcrud set imagefile2='$imgnewfile2' where ID='$eid'");

    if($query)
    {
      unlink($ppic12);
      echo "<script>alert('Profile pic updated successfully');</script>";
    }
    else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
  }
 }
?>

<?php
 include('../dbconfig.php');
 if(isset($_POST['SUBMIT4']))
 {
  $eid=$_GET['editid'];
  $oldppic3=$_POST['oldpic3'];
  $ppic13="profilepics/".$oldppic3; 

  $newpicture3=$_FILES["newpic3"]["name"];
  $extension=substr($newpicture3,strlen($newpicture3)-4,strlen($newpicture3));
  $allowed_extensions=array(".jpg",".jpeg",".png",".gif");

  if(!in_array($extension, $allowed_extensions))
  {
    echo "<script>alert('Invalid format.');</script>";
  }
  else
  {
    //$imgnewfile3=$newpicture3;
    $imgnewfile3=md5($newpicture3).time().$extension;
    move_uploaded_file($_FILES['newpic3']['tmp_name'], "profilepics/".$imgnewfile3);
    $query=mysqli_query($con,"update productcrud set imagefile3='$imgnewfile3' where ID='$eid'");

    if($query)
    {
      unlink($ppic13);
      echo "<script>alert('Profile pic updated successfully');</script>";
    }
    else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
  }
 }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Product Crud</title>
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
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Product Crud</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Edit</li>
         <!-- <li class="breadcrumb-item active">Elements</li>-->
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
     

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> Edit Details</h5>

             
              <form  method="POST" enctype="multipart/form-data" >


  <?php
$eid=$_GET['editid'];
$ret=mysqli_query($con,"select * from productcrud where ID='$eid'");
while ($row=mysqli_fetch_array($ret)) {
?>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Product Name</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="pname" value="<?php  echo $row['ProductName'];?>">
                  </div>
                  
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Category</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="cname" value="<?php  echo $row['Category'];?>">
                  </div>
                </div>


                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Storage capacity</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="storagecapacity" value="<?php  echo $row['storagecapacity'];?>">
                  </div>
                </div>


                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Description</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="description" value="<?php  echo $row['description'];?>">
                  </div>
                </div>


                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Price</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="price" value="<?php  echo $row['Price'];?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Image</label>
                  <div class="col-sm-10">
                    <img src="profilepics/<?php echo $row['imagefile'];?>" width="180" height="180">
                     <input type="hidden" name="oldpic" value="<?php echo $row['imagefile'];?>"><br>
                    <input type="file" name="newpic" class="form-control"><br>
                    <button type="submit" name="SUBMIT1" class="btn btn-success">Image upload</button>
                   <!-- <input type="file" class="form-control"  id="formFile" name="imagefile">-->
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Brand</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="brand" value="<?php  echo $row['Brand'];?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Image 1</label>
                  <div class="col-sm-10">
                    <img src="profilepics/<?php echo $row['imagefile1'];?>" width="180" height="180">
                    <input type="hidden" name="oldpic1" value="<?php echo $row['imagefile1'];?>"><br>
                    <input type="file" name="newpic1" class="form-control"><br>
                    <button type="submit" name="SUBMIT2" class="btn btn-success">Image upload</button>
                   <!-- <input type="file" class="form-control"  id="formFile1" name="imagefile1">-->
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Image 2</label>
                  <div class="col-sm-10">
                    <img src="profilepics/<?php echo $row['imagefile2'];?>" width="180" height="180">
                    <input type="hidden" name="oldpic2" value="<?php echo $row['imagefile2'];?>"><br>
                    <input type="file" name="newpic2" class="form-control"><br>
                    <button type="submit" name="SUBMIT3" class="btn btn-success">Image upload</button>
                   <!-- <input type="file" class="form-control"  id="formFile2" name="imagefile2">-->
                  </div>
                </div>



                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Image 3</label>
                  <div class="col-sm-10">
                    <img src="profilepics/<?php echo $row['imagefile3'];?>" width="180" height="180">
                    <input type="hidden" name="oldpic3" value="<?php echo $row['imagefile3'];?>"><br>
                    <input type="file" name="newpic3" class="form-control"><br>
                    <button type="submit" name="SUBMIT4" class="btn btn-success">Image upload</button>
                   <!-- <input type="file" class="form-control"  id="formFile3" name="imagefile3">-->
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Product Status</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="productstatus" value="<?php  echo $row['productstatus'];?>">
                  </div>
                </div>

                 <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Stock</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="stock" value="<?php  echo $row['stock'];?>">
                  </div>
                </div>
<?php 
}?>
                 <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Submit</label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-success btn-medium btn-block" name="submit">Update</button>
                  </div>
                </div>

              </form>
            </div>
          </div>
 </div>
    </section>

  </main>

  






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
