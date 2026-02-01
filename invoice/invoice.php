<?php
// Include FPDF library
require('fpdf.php');

// Database credentials
include("../dbconnection.php");

include("../phonepe/success.php");

session_start();



// Function to generate a random invoice number
function generateInvoiceNumber() {
    return 'INV-' . strtoupper(uniqid()) . '-' . rand(1000, 9999);
}

// Generate a random invoice number
$invoiceNumber = generateInvoiceNumber();

// Create instance of FPDF
$pdf = new FPDF();

// Add a page to the PDF
$pdf->AddPage();

// Set title font
$pdf->SetFont('Arial', 'B', 16);

// Add title
$pdf->Cell(200, 10, 'INVOICE', 0, 1, 'C');

// Line break
$pdf->Ln(10);



$pid=$_GET['prid'];

$userid=$_SESSION['user_id'];
// Fetch Payment Date and Transaction ID from the database
$sqlPayment = "SELECT payment_date, transaction_id FROM pg where userid= '$userid' AND productid='$pid'"; // Adjust query as necessary
$resultPayment = $con->query($sqlPayment);

// Initialize variables for Payment Date and Transaction ID
$paymentDate = '';
$transactionId = '';

if ($resultPayment->num_rows > 0) {
    // Fetch the data
    $rowPayment = $resultPayment->fetch_assoc();
    $paymentDate = $rowPayment['payment_date'];
   // echo $paymentDate;
    $transactionId = $rowPayment['transaction_id'];
} else {
    // Default values in case no data found
    //$paymentDate = date('Y-m-d');
    $paymentDate = date('d-m-y H:i:s');
    $transactionId = generateTransactionId();
}

// Invoice details
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(100, 10, 'Invoice No: ' . $invoiceNumber, 0, 1);
$pdf->Cell(100, 10, 'Payment Date: ' . $paymentDate, 0, 1);

// Add Transaction ID row
$pdf->Cell(100, 10, 'Transaction ID: ' . $transactionId, 0, 1);

// Line break
$pdf->Ln(10);



// Fetch customer details (dynamic "Billed To" section)
$sqlCustomer = "SELECT firstname, lastname, address, city, country, zipcode, tel FROM pg where userid= '$userid' AND productid='$pid'"; // Adjust with your actual table and columns
$resultCustomer = $con->query($sqlCustomer);

// Initialize variables for customer details
$firstname = '';
$lastname = '';
$address = '';
$city = '';
$country = '';
$zipcode = '';
$tel = '';

if ($resultCustomer->num_rows > 0) {
    // Fetch the data
    $rowCustomer = $resultCustomer->fetch_assoc();
    $firstname = $rowCustomer['firstname'];
    $lastname = $rowCustomer['lastname'];
    $address = $rowCustomer['address'];
    $city = $rowCustomer['city'];
    $country = $rowCustomer['country'];
    $zipcode = $rowCustomer['zipcode'];
    $tel = $rowCustomer['tel'];
} else {
    // Default values in case no customer data is found
    $firstname = 'John';
    $lastname = 'Doe';
    $address = '123 Main St';
    $city = 'City';
    $country = 'Country';
    $zipcode = '00000';
    $tel = '000-000-0000';
}

// Customer details - Billed To section
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(100, 10, 'Billed To:', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(100, 10, $firstname . ' ' . $lastname, 0, 1);
$pdf->Cell(100, 10, $address, 0, 1);
$pdf->Cell(100, 10, $city . ', ' . $zipcode, 0, 1);
$pdf->Cell(100, 10, $country, 0, 1);
$pdf->Cell(100, 10, 'Tel: ' . $tel, 0, 1);

// Line break
$pdf->Ln(10);

// Add a horizontal line under "Billed To"
$pdf->Cell(200, 0, '', 'T', 1, 'C');
$pdf->Ln(10);

// Table header for items
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(38, 10, 'Product Name', 1, 0, 'C');
$pdf->Cell(16, 10, 'Quantity', 1, 0, 'C');
$pdf->Cell(22, 10, 'Price', 1, 0, 'C');
$pdf->Cell(30, 10, 'Amount', 1, 0, 'C');
$pdf->Cell(30, 10, 'CGST', 1, 0, 'C');
$pdf->Cell(30, 10, 'SGST', 1, 0, 'C');
$pdf->Cell(32, 10, 'Total', 1, 1, 'C');

// Set font for the table rows
$pdf->SetFont('Arial', '', 10);


$productid=$_GET['prid'];

// Fetch data from database for products
$sql = "SELECT productname, productqty, productprice, amount FROM pg where userid= '$userid' AND productid='$pid'"; // Adjust with your actual table and column names
$result = $con->query($sql);

$totalAmount = 0;

// Check if there are results and loop through each row
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Shorten the product name if it is too long
        $productName = $row['productname'];
        $maxLength = 15;  // Set the max length for the product name
        if (strlen($productName) > $maxLength) {
            $productName = substr($productName, 0, $maxLength) . '...';  // Add ellipsis if name is truncated
        }

        $amount = $row['amount'];
        $cgst = $amount * 0.09; // 9% CGST
        $sgst = $amount * 0.09; // 9% SGST
        $total = $amount + $cgst + $sgst;

        // Add rows to table
        $pdf->Cell(38, 10, $productName, 1, 0);
        $pdf->Cell(16, 10, $row['productqty'], 1, 0, 'C');
        $pdf->Cell(22, 10, number_format($row['productprice'], 2), 1, 0, 'C');
        $pdf->Cell(30, 10, number_format($amount, 2), 1, 0, 'C');
        $pdf->Cell(30, 10, number_format($cgst, 2), 1, 0, 'C');
        $pdf->Cell(30, 10, number_format($sgst, 2), 1, 0, 'C');
        $pdf->Cell(32, 10, number_format($total, 2), 1, 1, 'C');  // Adjusted width for 'Total'

        // Add to total amount
        $totalAmount += $total;
    }
} else {
    echo "0 results";
}

// Line break
$pdf->Ln(10);

// Total amount (including taxes)
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(100, 10, 'Total Amount (Including CGST and SGST)', 0, 0, 'R');
$pdf->Cell(30, 10, '$' . number_format($totalAmount, 2), 0, 1, 'C');

// Add a horizontal line under the total
$pdf->Cell(200, 0, '', 'T', 1, 'C');
$pdf->Ln(10);

// Output the PDF
$pdf->Output('I', 'invoice_' . $invoiceNumber . '.pdf');
?>
