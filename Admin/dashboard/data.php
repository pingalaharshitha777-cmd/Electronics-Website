<?php
header('Content-Type: application/json');

// Database connection
//$conn = mysqli_connect("localhost", "root", "", "electronics", "3308");
$con= mysqli_connect("localhost","u550023755_harshitha_root","Harshitha@2024","u550023755_harshitha");

// Check connection
if (!$conn) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Query to count each product grouped by productid
/*$sqlQuery ="SELECT productid, productname AS productname, COUNT(*) AS productcount 
FROM pg 
GROUP BY productid, productname"; */

$sqlQuery="SELECT productid, productname AS productname, productqty AS productqty 
FROM pg 
GROUP BY productid";

//$sqlQuery="SELECT productid, MAX(productname) AS productname, COUNT(*) AS productcount FROM pg GROUP BY productid";

$result = mysqli_query($conn, $sqlQuery);

$data = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            'productname' => $row['productname'],
            'productqty' => (int)$row['productqty']

        ];
    }
}
//print_r($data); // Just for debug

//print_r($row);


mysqli_close($conn);

echo json_encode($data);
?>
