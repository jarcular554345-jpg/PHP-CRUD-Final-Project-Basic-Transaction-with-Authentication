<?php
include("config/database.php");


if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if(empty($username) || empty($email) || empty($password)){
        echo "All fields are required!";
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users(username,email,password) VALUES(?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username, $email, $hashed_password]);

    // Show success message and login button
    echo "<p class='message'>Registration Successful!</p>";
    echo "<a href='login.php'><button type='button'>Go to Login</button></a>";
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Register</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<br><br>

<input type="email" name="email" placeholder="Email" required>
<br><br>

<input type="password" name="password" placeholder="Password" required>
<br><br>

<button type="submit">Register</button>
</form>

<!-- Add login button in case user already has an account -->
<p style="text-align:center; margin-top:10px;">
    <a href="login.php"><button type="button">Login</button></a>
</p>
</div>