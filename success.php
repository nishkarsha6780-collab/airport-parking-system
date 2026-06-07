<?php
session_start();
include 'db.php';

$parking_id = $_SESSION['parking_id'];
$price = $_SESSION['price'];
$cust_id = $_SESSION['cust_id'];

// Get latest booking
$q = mysqli_query($conn,"
SELECT b.booking_id, b.booking_date, p.slot_no, p.airport
FROM booking b
JOIN parking p ON b.parking_id = p.parking_id
WHERE b.cust_id = $cust_id
ORDER BY b.booking_id DESC LIMIT 1
");

$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Receipt</title>
<link rel="stylesheet" href="receipt.css">
</head>

<body>

<div class="receipt-box" id="receipt">

<h2>✈ Parking Receipt</h2>

<p><b>Booking ID:</b> <?php echo $data['booking_id']; ?></p>
<p><b>Airport:</b> <?php echo $data['airport']; ?></p>
<p><b>Slot No:</b> <?php echo $data['slot_no']; ?></p>
<p><b>Date:</b> <?php echo $data['booking_date']; ?></p>
<p><b>Amount Paid:</b> ₹<?php echo $price; ?></p>
<p><b>Status:</b> Paid ✅</p>

<hr>

<button onclick="printReceipt()">Print Receipt</button>
<a href="dashboard.php">Go Home</a>

</div>
<script>
function printReceipt() {
    window.print();
}
</script>

</body>
</html>