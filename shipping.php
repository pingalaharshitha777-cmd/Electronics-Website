
<?php
if(isset($_POST["submit2"])){


    $con= mysqli_connect("localhost","root","","electronics","3306");

   // $query=$con->query("SELECT * FROM tbl_user WHERE username='".$username."'");
    //$numrows=mysqli_num_rows($query);
    //if($numrows==0)
    //{


    $firstname=$_POST['firstname'];
    $lastname=$_POST['lastname'];
    $email=$_POST['email'];
    $address=$_POST['address'];
     $city=$_POST['city'];
    $country=$_POST['country'];
     $zipcode=$_POST['zipcode'];
    $tel=$_POST['tel'];
    

    $sql="INSERT INTO shipping(firstname,lastname,email,address,city,country,zipcode,tel) VALUES('$firstname','$lastname','$email','$address','$city','$country','$zipcode','$tel')";

    $result=$con->query($sql);


    if($result){
    echo '<script> alert("Shipping details saved successfully")</script>';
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