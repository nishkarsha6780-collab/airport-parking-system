

<?php
session_start();
include 'db.php';
if(!isset($_SESSION['cust_id'])){ header("Location: login.php"); exit(); }
?>
<head>
    <title>Search Parking</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .search-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    padding: 15px 20px;
    border-radius: 40px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    flex-wrap: wrap;
}

.field {
    display: flex;
    flex-direction: column;
    font-size: 12px;
}

.field label {
    color: gray;
    font-size: 12px;
}

.input-box {
    display: flex;
    align-items: center;
    gap: 5px;
}

.input-box input {
    border: none;
    outline: none;
    font-size: 14px;
}

.airport {
    display: flex;
    align-items: center;
    gap: 5px;
}

.airport select {
    border: none;
    outline: none;
    font-size: 14px;
}

.divider {
    height: 40px;
    width: 1px;
    background: #ddd;
}

.search-btn {
    margin-left: auto;
    background: linear-gradient(to right, #2d6cdf, #1e4ed8);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.3s;
}

.search-btn:hover {
    transform: scale(1.05);
}</style>
</head>
<body>

<div class="container">

<h2>Search Parking</h2>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<form method="POST">
<div class="search-bar">

    <!-- Airport -->
    <div class="field airport">
        <i class="fa fa-plane"></i>
        <select name="airport">
            <option>Select Airport</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Pune">Pune</option>
        </select>
    </div>

    <div class="divider"></div>

    <!-- Entry -->
    <div class="field">
        <label>Entry Date</label>
        <div class="input-box">
            <i class="fa fa-calendar"></i>
            <input type="date" name="entry_date" required>
        </div>
    </div>

    <div class="field">
        <label>Time</label>
        <div class="input-box">
            <i class="fa fa-clock"></i>
            <input type="time" name="entry_time" required>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Exit -->
    <div class="field">
        <label>Exit Date</label>
        <div class="input-box">
            <i class="fa fa-calendar"></i>
            <input type="date" name="exit_date" required>
        </div>
    </div>

    <div class="field">
        <label>Time</label>
        <div class="input-box">
            <i class="fa fa-clock"></i>
            <input type="time" name="exit_time" required>
        </div>
    </div>

    <!-- Button -->
    <button class="search-btn" name="search">Search</button>


<a href="history.php" class="btn btn-info">My Bookings</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</form>

<hr>
<?php
if(isset($_POST['search'])){

$airport=$_POST['airport'];
$entry=strtotime($_POST['entry_date']." ".$_POST['entry_time']);
$exit=strtotime($_POST['exit_date']." ".$_POST['exit_time']);

if($exit > $entry){

$hours=ceil(($exit-$entry)/3600);

// get all slots
$q=mysqli_query($conn,"SELECT * FROM parking WHERE airport='$airport' AND isoccupied=0");

echo "<h3>Select Slot</h3>";

while($row=mysqli_fetch_assoc($q)){

$price=$hours * $row['price_per_hour'];
?>

<div class="slot-box">

<h4>Slot: <?php echo $row['slot_no']; ?></h4>
<p>Plan: <?php echo $row['plan_name']; ?></p>
<p>Price: ₹<?php echo $price; ?></p>

<form method="POST" action="payment.php">
<input type="hidden" name="parking_id" value="<?php echo $row['parking_id']; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">
<button>Select & Pay</button>
</form>

</div>

<?php
}

}else{
echo "<p style='color:red;'>Invalid Time</p>";
}
}
?>
</div>
</body>