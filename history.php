<?php
session_start();
include 'db.php';

if(!isset($_SESSION['cust_id'])){
    header("Location: login.php");
    exit();
}

$cust_id = $_SESSION['cust_id'];

$q =pg_query($conn,"
SELECT b.booking_id, p.slot_no, p.airport, p.plan_name, b.booking_date
FROM booking b
JOIN parking p ON b.parking_id = p.parking_id
WHERE b.cust_id = $cust_id
");
?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: url('images/home.jpg') no-repeat center center/cover;
    font-family: Arial, sans-serif;
    background-size: cover;
    height: 100vh;
    margin: 0;

}

/* Container Styling */
.container {
    background: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0,0,0,0.3);
}

/* Heading */
h2 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Table */
.table {
    border-radius: 10px;
    overflow: hidden;
}

/* Header */
.table th {
    background-color: #343a40;
    color: white;
    text-align: center;
}

/* Data */
.table td {
    text-align: center;
    vertical-align: middle;
}

/* Hover effect */
.table tbody tr:hover {
    background-color: #f2f2f2;
    transition: 0.3s;
}

/* Button */
.btn-danger {
    border-radius: 20px;
    padding: 5px 15px;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    .table {
        font-size: 12px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

<div class="container mt-5">

<h2>My Bookings</h2>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Slot</th>
<th>Airport</th>
<th>Plan</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=pg_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['booking_id']; ?></td>
<td><?php echo $row['slot_no']; ?></td>
<td><?php echo $row['airport']; ?></td>
<td><?php echo $row['plan_name']; ?></td>
<td><?php echo $row['booking_date']; ?></td>

<td>
<form method="POST" action="cancel.php">
<input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
<button class="btn btn-danger btn-sm"
onclick="return confirm('Cancel booking?')">
Cancel
</button>
</form>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>