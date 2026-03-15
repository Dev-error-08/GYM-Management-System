<?php
// Include database configuration
include_once("config.php");

// Get form data
$paycode = $_POST['paycode'];
$amount = $_POST['amount'];
$paydt = $_POST['paydt'];

// Insert into database
$query = "INSERT INTO payment (paycode, amount, paydt) 
          VALUES (?, ?, ?)";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("sds", $paycode, $amount, $paydt);
$stmt->execute();

// Redirect back to display page
header("Location: pdisp.php");
exit();
?>