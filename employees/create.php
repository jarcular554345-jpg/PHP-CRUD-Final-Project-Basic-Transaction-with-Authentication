<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$position=$_POST['position'];
$salary=$_POST['salary'];
$department=$_POST['department'];

if($salary<0){
echo "Salary cannot be negative";
exit();
}

$sql="INSERT INTO employees(name,position,salary,department) VALUES(?,?,?,?)";
$stmt=$conn->prepare($sql);
$stmt->execute([$name,$position,$salary,$department]);

header("Location: ../dashboard.php");
exit();
}
?>

<link rel="stylesheet" href="../style.css">

<div class="container">

<h2>Add Employee</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="text" name="position" placeholder="Position" required>

<input type="number" name="salary" placeholder="Salary" required>

<input type="text" name="department" placeholder="Department" required>

<button type="submit">Save</button>

</form>

</div>