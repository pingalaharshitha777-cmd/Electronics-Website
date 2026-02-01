<?php


session_start();


include_once("db.php");


	$userid=$_SESSION['user_id'];
    $firstname=$_GET['firstname'];
    $lastname=$_GET['lastname'];
    $email=$_GET['email'];
    $address=$_GET['address'];
     $city=$_GET['city'];
    $country=$_GET['country'];
     $zipcode=$_GET['zipcode'];
    $tel=$_GET['tel'];
    $amount=$_GET['amount'];
	
	$code=$_POST['code']; // post from api server
	$transactionid=$_POST['providerReferenceId']; // post from api server

	if($transactionid!=""){
	
	date_default_timezone_set("Asia/Calcutta");
    $datetime = date('Y-m-d H:i:s ', time());   

print_r($_SESSION['cart_item']);

foreach($_SESSION['cart_item'] as $item)
    { 
      $productname=$item['ProductName'];
      $productqty=$item['quantity'];
      $productprice=$item['Price'];
      $productid=$item['ID'];

      $newstock=$item['stock']-$productqty;


	$insert= $con->query("INSERT INTO pg(productid,productname,productqty,productprice,amount,userid,firstname,lastname,email,address,city,country,zipcode,tel,payment_date,transaction_id) VALUES('$productid','$productname','$productqty','$productprice','$amount','$userid','$firstname','$lastname','$email','$address','$city','$country','$zipcode','$tel','$datetime','$transactionid'); ");

	$sql= $con->query("UPDATE productcrud SET stock = '$newstock' WHERE productid = '$productid';");




/*$insert=$con->query("INSERT INTO bonnisha_booking_confirm(book_id, fullname, email, contact, address, pincode, product_name, product_qty, product_price, product_total_price, payment_status,transactionId, order_status) VALUES('$userid','$fullname','$email','$contact','$address','$pincode','$product_name','$product_qty','$product_price','$product_total_price','$code','$transactionid','$order_status'); ");*/


}
	
	
	if($insert)
		{
			echo '<script>alert("PAYMENT DONE SUCCESSFULLY !");</script>';

			echo '<script>window.location.href = "../User/userorders.php";</script>';

			

		}
		else
		{
			echo '<script>alert("SOME ERROR OCCURED !\nFAILED TO PLACE ORDER");</script>';
		}

	}


?>