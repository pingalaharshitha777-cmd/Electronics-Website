
<?php
if(isset($_POST["submit1"])){


  //  $con= mysqli_connect("localhost","root","","electronics","3306");

    $con= mysqli_connect("localhost","u550023755_harshitha_root","Harshitha@2024","u550023755_harshitha");

   


    $firstname=$_POST['firstname'];
    $lastname=$_POST['lastname'];
    $email=$_POST['email'];
    $address=$_POST['address'];
     $city=$_POST['city'];
    $country=$_POST['country'];
     $zipcode=$_POST['zipcode'];
    $tel=$_POST['tel'];
    

    $sql="INSERT INTO billing(firstname,lastname,email,address,city,country,zipcode,tel) VALUES('$firstname','$lastname','$email','$address','$city','$country','$zipcode','$tel')";

    $result=$con->query($sql);


    if($result){
    echo '<script> alert("Billing details saved successfully")</script>';
     header("location: checkout.php");

    } else {
    echo "Failure!";
    }

   

} 

//else {
    //echo "All fields are required!";
//}

?>



</body>

<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/script.js"></script>

</html>