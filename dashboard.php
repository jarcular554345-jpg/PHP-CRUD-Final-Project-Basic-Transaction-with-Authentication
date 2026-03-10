<?php
session_start();


// Session protection: redirect to login if not logged in
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Include database connection
include("config/database.php");

// Fetch all employees
$sql = "SELECT * FROM employees";
$stmt = $conn->query($sql);
?>

<link rel="stylesheet" href="style.css">
<h2>Employee Dashboard</h2>

<a href="employees/create.php">Add Employee</a> | <a href="logout.php">Logout</a>
<br><br>

<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Name</th>
    <th>Position</th>
    <th>Salary</th>
    <th>Department</th>
    <th>Action</th>
</tr>

<?php foreach($stmt as $row){ ?>
<tr>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['position']); ?></td>
    <td><?php echo htmlspecialchars($row['salary']); ?></td>
    <td><?php echo htmlspecialchars($row['department']); ?></td>
    <td>
        <a href="employees/edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="employees/delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete employee?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>