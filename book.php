<?php
session_start();
include 'db.php';

$cust_id=$_SESSION['cust_id'];
$parking_id=$_SESSION['parking_id'];
$price=$_SESSION['price'];

mysqli_query($conn,"UPDATE parking SET isoccupied=1 WHERE parking_id=$parking_id");

mysqli_query($conn,"INSERT INTO booking(cust_id,parking_id) VALUES($cust_id,$parking_id)");
$booking_id=mysqli_insert_id($conn);

mysqli_query($conn,"INSERT INTO payment(booking_id,amount,status) VALUES($booking_id,$price,'Paid')");

header("Location: success.php");
?>