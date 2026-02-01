<?php


$server = "localhost";
//$username = "root";
$username = "u550023755_harshitha_root";
//$password = "";
$password = "Harshitha@2024";
//$database = "electronics";
$database = "u550023755_harshitha";

//$con = new mysqli($server,$username,$password,$database,3308);

$con = new mysqli($server,$username,$password,$database);

if($con->connect_error) {
	die("Connection failed : " . $con->connect_error);
}


?>