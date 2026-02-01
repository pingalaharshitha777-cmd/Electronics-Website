
<?php

include("dbconfig.php");

if(isset($_POST["S"])){

if(!empty($_POST['user']) && !empty($_POST['pass'])) {
	$user=$_POST['user'];
	$pass=$_POST['pass'];
	//console.log($user);

	//$con= mysqli_connect("localhost","root","","electronics","3306");
	//$con= mysqli_connect("localhost","u550023755_harshitha_root","Harshitha@2024","u550023755_harshitha");
   
	$query=$con->query("SELECT * FROM admin WHERE username='".$user."' AND password='".$pass."'");
     
	$numrows=mysqli_num_rows($query);
	if($numrows!=0)
	{
	while($row=mysqli_fetch_assoc($query))//picks up every row's username and password
	{
	$dbusername=$row['username'];
	$dbpassword=$row['password'];
	//console.log($dbusername);
	//console.log($dbpassword);
	}// to differentiate and segregate the username and password seperately, we do the above two statements as data from a database is fetched together.

	if($user == $dbusername && $pass == $dbpassword)
	{
	session_start();
	$_SESSION['sess_user']=$user;


	/* Redirect browser */
	header("location: dashboard/index.php");
	}
	} else {
	echo '<script> alert("Invalid username or password!")</script>';
	}

} else {
	echo "All fields are required!";
}
}
?>


