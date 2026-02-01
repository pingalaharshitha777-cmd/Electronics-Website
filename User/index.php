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

                <form class="floating-form" action="index.php" method="POST">
                <div class="row">
                   
                    <div class="col-lg-5 col-md-6 no-padding">
                        <div class="login-box">
                            <h5>Welcome Back!</h5>


                             <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-user"></i> Username</label>
                                <input type="text" name="user" class="form-control form-control-sm">
                            </div>

                            <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-unlock-alt"></i> Password</label>
                                <input type="text" name="pass" class="form-control form-control-sm">
                            </div>

                            

                           <!-- <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-envelope"></i> Email Address</label>
                                <input type="text" name="email" class="form-control form-control-sm">
                            </div>

                             <div class="login-row row no-margin">
                                <label for=""><i class="fas fa-unlock-alt"></i> Password</label>
                                <input type="text" class="form-control form-control-sm">
                            </div>-->

                             <div class="login-row row forrr no-margin">
                               <p> <input type="checkbox"> Remember Me</p>
                               <p><a class="vgh" href="">Forgot Password?</a></p>
                            </div>

                             <div class="login-row btnroo row no-margin">
                                <button type="submit" class="btn btn-primary btn-sm" name="S" value="Sign In" formaction="index.php">Sign In</button>
                            </div>
                        </form>
                              <!-- <button class="btn btn-primary btn-sm"> Sign In</button>-->
                              <div class="login-row btnroo row no-margin">
                               <button class="btn btn-success  btn-sm" id="myButton" type="submit-button" formaction="signup.php"> Don't have an account? Sign Up</button>
                            </div>
                           <!-- <div class="login-row donroo row no-margin">
                               <p>Dont have an Account ? <a href="">Sign Up</a></p>
                            </div>-->


                        </div>
                    </div>
                    
                     <div class="col-lg-7 col-md-6 img-box">
                        <img src="assets/images/7.jpg" style="width: 800px; height: 300px;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    

</body>

<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/script.js"></script>

</html>



                <?php

                include("../dbconnection.php");
                        
if(isset($_POST["S"])){

if(!empty($_POST['user']) && !empty($_POST['pass'])) {
    $user=$_POST['user'];
    $pass=$_POST['pass'];
    //console.log($user);




    //$con= mysqli_connect("localhost","u550023755_harshitha_root","Harshitha@2024","u550023755_harshitha");


    //$con= mysqli_connect("localhost","root","","electronics","3306");
   
    //$query=$con->query("SELECT * FROM tbl_user WHERE username='".$user."' AND password='".$pass."'");
    $query=$con->query("SELECT userid, username, password FROM tbl_user WHERE username='".$user."' AND password='".$pass."'");
     
    $numrows=mysqli_num_rows($query);
    if($numrows!=0)
    {
    while($row=mysqli_fetch_assoc($query))//picks up every row's username and password
    {
    $dbusername=$row['username'];
    $dbpassword=$row['password'];
    $dbuserid=$row['userid'];
   
    }// to differentiate and segregate the username and password seperately, we do the above two statements as data from a database is fetched together.

    if($user == $dbusername && $pass == $dbpassword)
    {
    session_start();
    $_SESSION['sess_user']=$user;

    $_SESSION['user_id'] = $dbuserid;

   // echo $_SESSION['user_id'];

    //echo "<script> alert('User Name: " . $_SESSION['sess_user'] . "');</script>";
    
   //  echo "<script> alert('User ID: " . $_SESSION['user_id'] . "');</script>";

    //sleep(3); 
    
    /* Redirect browser */
   header("Location: ../index.php");
    }
    } else {
    echo '<script> alert("Invalid username or password!")</script>';
    
    }

} else {
    echo "All fields are required!";
}
}
?>


