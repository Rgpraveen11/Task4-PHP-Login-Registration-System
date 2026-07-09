<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($result)>0){

$row=mysqli_fetch_assoc($result);

if(password_verify($password,$row['password'])){

$_SESSION['user']=$row['name'];

header("Location:dashboard.php");

}else{

echo "Wrong Password";

}

}else{

echo "User Not Found";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">

<h2>Login</h2>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

</body>
</html>