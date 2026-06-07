<?php include 'db.php';
if(isset($_POST['register'])){
$name=$_POST['name'];
$phone=$_POST['phone'];
$vehicle=$_POST['vehicle'];
$password=$_POST['password'];
mysqli_query($conn,"INSERT INTO customer(cust_name,phone_no,vehicle_no,password)
VALUES('$name','$phone','$vehicle','$password')");
echo "<script>
alert('Registered Successfully');
window.location.href='login.php';
</script>";


}
?>
<!DOCTYPE html>
<html><head>
<link rel="stylesheet" href="register.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container mt-5 col-md-5">
<div class="card p-4">
<h3 class="text-center">Register</h3>
<form method="post">
<input type="text" name="name" class="form-control mb-3" placeholder="Name" required>
<input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>
<input type="text" name="vehicle" class="form-control mb-3" placeholder="Vehicle No" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<input type="password" name="cpassword" class="form-control mb-3" placeholder="Confirm Password" required>
<button type="submit" name="register" class="btn btn-primary w-100">Register</button>

</form>
</div></div></body></html>