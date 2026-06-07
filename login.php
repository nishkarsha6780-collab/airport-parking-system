<?php include 'db.php'; session_start();
if(isset($_POST['login'])){
$name=$_POST['name'];
$password=$_POST['password'];
$result=mysqli_query($conn,"SELECT * FROM customer WHERE cust_name='$name' AND password='$password'");
if(mysqli_num_rows($result)>0){
$row=mysqli_fetch_assoc($result);
$_SESSION['cust_id']=$row['cust_id'];
header("Location: dashboard.php");
exit();
}else{
echo "Invalid Login";
}
}
?>

<!DOCTYPE html>
<html><head>
<link rel="stylesheet" href="login.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container mt-5 col-md-5">
<div class="card p-4">
<h3 class="text-center">Login</h3>
<form method="post">
<input type="text" name="name" class="form-control mb-3" placeholder="Name">
<input type="password" name="password" class="form-control mb-3" placeholder="Password">
<button type="submit" name="login" class="btn btn-success w-100">Login</button>
</form>
</div></div></body></html>