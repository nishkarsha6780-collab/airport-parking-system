<?php
session_start();

$_SESSION['parking_id'] = $_POST['parking_id'];
$_SESSION['price'] = $_POST['price'];


$price = $_SESSION['price'];
?>

<!DOCTYPE html>
<html>
<head>
<title>UPI Payment</title>
<link rel="stylesheet" href="payment.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="payment-box">

<h2>UPI Payment</h2>

<p class="amount">Amount: ₹<?php echo $price; ?></p>

<div class="qr">
<img src="images/qr.png"=<?php echo $price; ?>&cu=INR">
</div>
<p class="note">Scan using GPay / PhonePe / Paytm</p>

<div class="note-icons">
    <img src="images/gpay.jpg" width="40">
    <img src="images/phonepe.png" width="40">
    <img src="images/paytm.png" width="40">
</div>   
<form action="book.php" method="POST">
    <button>I Have Paid</button>
</form>

</div>

</body>

</body>
</html>