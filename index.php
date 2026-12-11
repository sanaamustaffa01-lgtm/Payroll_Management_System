
<?php
include 'db.php';
if (isset($_POST['add_employee'])) {

    $full_name = $_POST['full_name'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $deductions = $_POST['deductions'];
    $hire_date = $_POST['hire_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO employees
(full_name, department, salary, deductions, hire_date, status)
VALUES ('$full_name', '$department', '$salary', '$deductions', '$hire_date', '$status')";
    


    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Employee added successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Management System</title>

    <style>
     
body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    margin: 0;
    padding: 30px;
    color: #243447;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h1 {
    text-align: center;
    color: #243b55;
    font-size: 30px;
}

h2 {
    color: #243b55;
    margin-top: 30px;
}

p {
    text-align: center;
    color: #718096;
}

input, select {
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    border: 1px solid #ccd5e0;
    border-radius: 7px;
    box-sizing: border-box;
}

button {
    background: #243b55;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

button:hover {
    background: #365b80;
}

table {
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
}

th {
    background: #243b55;
    color: white;
    padding: 12px;
}

td {
    padding: 11px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}
   
    </style>
</head>

<body>

<div class="container">
    <h1>Payroll Management System</h1>
    <p>Employee Salary Management</p>
    <hr>

<h2>Add New Employee</h2>

<form method="POST">
    <label>Full Name:</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Department:</label><br>
    <input type="text" name="department" required><br><br>

    <label>Basic Salary:</label><br>
    <input type="number" name="salary" step="0.01" required><br><br>
    <label>Deductions:</label><br>
<input type="number" name="deductions" step="0.01" value="0" min="0" required><br><br>

    <label>Hire Date:</label><br>
    <input type="date" name="hire_date" required><br><br>

    <label>Status:</label><br>
    <select name="status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br><br>

    <button type="submit" name="add_employee">Add Employee</button>
</form>
<hr>

<h2>Employee List</h2>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Department</th>
        <th>Salary</th>
        <th>Deductions</th>
<th>Net Salary</th>
        <th>Hire Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM employees");

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['employee_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['department']) . "</td>";
        echo "<td>" . $row['salary'] . "</td>";
        echo "<td>" . $row['deductions'] . "</td>";
echo "<td>" . ($row['salary'] - $row['deductions']) . "</td>";
        echo "<td>" . $row['hire_date'] . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "<td>
<a href='edit.php?id=" . $row['employee_id'] . "'>Edit</a> |
<a href='delete.php?id=" . $row['employee_id'] . "' onclick=\"return confirm('Are you sure you want to delete this employee?')\">Delete</a>| <a href='payslip.php?id=" . $row['employee_id'] . "'>Payslip</a>
</td>";
        echo "</tr>";
    }
    ?>
</table>
</div>

</body>
</html>
