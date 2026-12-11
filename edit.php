
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM employees WHERE employee_id = $id");
$employee = $result->fetch_assoc();

if (isset($_POST['update_employee'])) {

    $full_name = $_POST['full_name'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $deductions = $_POST['deductions'];
    $hire_date = $_POST['hire_date'];
    $status = $_POST['status'];

    $sql = "UPDATE employees SET
        full_name = '$full_name',
        department = '$department',
        salary = '$salary',
        deductions = '$deductions',
        hire_date = '$hire_date',
        status = '$status'
        WHERE employee_id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee</title>
</head>
<body>

<h1>Edit Employee</h1>

<form method="POST">

    <label>Full Name:</label><br>
    <input type="text" name="full_name"
    value="<?php echo htmlspecialchars($employee['full_name']); ?>" required><br><br>

    <label>Department:</label><br>
    <input type="text" name="department"
    value="<?php echo htmlspecialchars($employee['department']); ?>" required><br><br>

    <label>Basic Salary:</label><br>
    <input type="number" name="salary" step="0.01"
    value="<?php echo $employee['salary']; ?>" required><br><br>

    <label>Deductions:</label><br>
    <input type="number" name="deductions" step="0.01"
    value="<?php echo $employee['deductions']; ?>" required><br><br>

    <label>Hire Date:</label><br>
    <input type="date" name="hire_date"
    value="<?php echo $employee['hire_date']; ?>" required><br><br>

    <label>Status:</label><br>
    <select name="status">
        <option value="Active" <?php if($employee['status']=="Active") echo "selected"; ?>>Active</option>
        <option value="Inactive" <?php if($employee['status']=="Inactive") echo "selected"; ?>>Inactive</option>
    </select><br><br>

    <button type="submit" name="update_employee">Update Employee</button>

</form>

</body>
</html>
