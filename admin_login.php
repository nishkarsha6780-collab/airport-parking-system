<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
$username=$_POST['username'];
$password=$_POST['password'];

$q=mysqli_query($conn,"SELECT * FROM admin WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($q)>0){
$_SESSION['admin']=true;
header("Location: admin_dashboard.php");
}else{
echo "Invalid Admin Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="admin_login.css">
</head>
<body>

<div class="login-box">
<h2>Admin Login</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

</div>
</body>
</html>