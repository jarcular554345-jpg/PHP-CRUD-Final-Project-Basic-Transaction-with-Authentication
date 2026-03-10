<?php
session_start();
include("config/database.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email=?";
$stmt=$conn->prepare($sql);
$stmt->execute([$email]);
$user=$stmt->fetch();

if($user && password_verify($password,$user['password'])){

$_SESSION['user']=$user['id'];

setcookie("last_login",date("Y-m-d H:i:s"),time()+3600);

header("Location: dashboard.php");
exit();
}
else{
$error = "Invalid login";
}
}
?>

<!-- CSS LINK -->
<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Login</h2>

<?php
if(isset($error)){
echo "<p class='message'>$error</p>";
}
?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>