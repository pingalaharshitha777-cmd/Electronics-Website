<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Stylish Bootstrap5 login Page Tempalte  | Smarteyeapps.com</title>
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
   <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
</head>

<body>
    
    <div class="container-fluid">
        <div class="container">
            <div class="col-xl-10 col-lg-11 mx-auto login-container">

                <form class="floating-form" action="signup.php" method="POST">
                <div class="row">
                   
                    <div class="col-lg-5 col-md-6 no-padding">
                        <div class="login-box">
                          <!--  <h5>Welcome Back!</h5>-->


                             <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-user"></i> Username</label>
                                <input type="text" name="username" class="form-control form-control-sm">
                            </div>

                            <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-envelope"></i> Email</label>
                                <input type="text" name="email" class="form-control form-control-sm">
                            </div>

                            <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-unlock-alt"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-sm">
                            </div>

                             <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-unlock-alt"></i> Confirm Password</label>
                                <input type="password" name="confirmpassword" class="form-control form-control-sm">
                            </div>

                         

                             <div class="login-row btnroo row no-margin">
                                <button type="submit" class="btn btn-primary btn-sm" name="reg" value="Sign Up">Sign Up</button>
                            </div>
                        </form>
                        <!--<div class="sign-up-txt">
                                        If you have an account? <a href="javascript:;" class="login-click">login</a>
                                    </div>-->

                                    <div class="login-row btnroo row no-margin">
                               <button class="btn btn-success  btn-sm" id="myButton" type="submit-button" formaction="index.php"> If you already have an account? Sign In</button>
                            </div>

                        </div>
                    </div>


                    
                    
                     <div class="col-lg-7 col-md-6 img-box">
                        <img src="assets/images/7.jpg" style="width: 800px; height: 300px;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    

<?php
if(isset($_POST["reg"])){

if(!empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['email']) && !empty($_POST['confirmpassword'])) {

    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirmpassword=$_POST['confirmpassword'];
    

    

   // $con= mysqli_connect("localhost","root","","electronics","3308");
    $con= mysqli_connect("localhost","u550023755_harshitha_root","Harshitha@2024","u550023755_harshitha");

    $query=$con->query("SELECT * FROM tbl_user WHERE username='".$username."'");
    $numrows=mysqli_num_rows($query);
    if($numrows==0)
    {
    $sql="INSERT INTO tbl_user(username,email,password,confirmpassword) VALUES('$username','$email','$password','$confirmpassword')";

    $result=$con->query($sql);


    if($result){
    echo '<script> alert("Account Successfully Created")</script>';

    } else {
    echo "Failure!";
    }

    } else {
    echo "That username already exists! Please try again with another.";
    }

} else {
    echo "All fields are required!";
}
}
?>



</body>

<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/script.js"></script>

</html>