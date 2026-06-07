<?php
session_start();
include 'db.php';

$booking_id=$_POST['booking_id'];

// get parking id
$q=mysqli_query($conn,"SELECT parking_id FROM booking WHERE booking_id=$booking_id");
$row=mysqli_fetch_assoc($q);

$parking_id=$row['parking_id'];

// free slot
mysqli_query($conn,"UPDATE parking 
SET available_slots = available_slots + 1 
WHERE parking_id=$parking_id");

// delete booking
mysqli_query($conn,"DELETE FROM booking WHERE booking_id=$booking_id");

// delete payment
mysqli_query($conn,"DELETE FROM payment WHERE booking_id=$booking_id");

echo "<script>
alert('Booking Cancelled & Refund Initiated');
window.location.href='history.php';
</script>";
?>