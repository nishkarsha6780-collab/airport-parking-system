<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// Default condition
$where = "";
$param = null;

// Check if date is selected
if(isset($_GET['booking_date']) && $_GET['booking_date'] != ''){
    $where = "WHERE b.booking_date = ?";
    $param = $_GET['booking_date'];
}

// Query
$query = "
SELECT b.booking_id, c.cust_name, p.slot_no, p.plan_name, p.price_per_hour,
p.airport, pay.amount, b.booking_date
FROM booking b
JOIN customer c ON b.cust_id=c.cust_id
JOIN parking p ON b.parking_id=p.parking_id
JOIN payment pay ON b.booking_id=pay.booking_id
$where
ORDER BY b.booking_date DESC
";

// Prepare statement
$stmt = mysqli_prepare($conn, $query);

if(!$stmt){
    die("Prepare Error: " . mysqli_error($conn));
}

// Bind only if filter exists
if($param){
    mysqli_stmt_bind_param($stmt, "s", $param);
}

// Execute
mysqli_stmt_execute($stmt);

// Get result
$result = mysqli_stmt_get_result($stmt);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>