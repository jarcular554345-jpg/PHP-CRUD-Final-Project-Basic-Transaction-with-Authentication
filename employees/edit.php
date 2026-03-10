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

// Fetch employee data
$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$employee = $stmt->fetch();

if(!$employee){
    echo "Employee not found!";
    exit();
}

// Handle form submission
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $salary = $_POST['salary'];
    $department = trim($_POST['department']);

    // Validation
    if(empty($name) || empty($position) || empty($salary) || empty($department)){
        echo "All fields are required!";
        exit();
    }

    if($salary < 0){
        echo "Salary cannot be negative!";
        exit();
    }

    // Update employee
    $sql = "UPDATE employees SET name=?, position=?, salary=?, department=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $position, $salary, $department, $id]);

    // Redirect to dashboard
    header("Location: ../dashboard.php");
    exit();
}
?>
<link rel="stylesheet" href="../style.css">
<h2>Edit Employee</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required>
<br><br>

<input type="text" name="position" value="<?php echo htmlspecialchars($employee['position']); ?>" required>
<br><br>

<input type="number" name="salary" value="<?php echo htmlspecialchars($employee['salary']); ?>" required>
<br><br>

<input type="text" name="department" value="<?php echo htmlspecialchars($employee['department']); ?>" required>
<br><br>

<button type="submit">Update</button>

</form>