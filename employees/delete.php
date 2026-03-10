<?php
session_start();

// Session protection
if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

include("../config/database.php");

// Get employee ID from URL
$id = $_GET['id'] ?? null;

if(!$id){
    echo "Invalid employee ID!";
    exit();
}

// Delete employee
$sql = "DELETE FROM employees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

// Redirect to dashboard
header("Location: ../dashboard.php");
exit();
?>