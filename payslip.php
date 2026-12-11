
<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Employee ID is missing.");
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM employees WHERE employee_id = $id");

if ($result->num_rows == 0) {
    die("Employee not found.");
}

$employee = $result->fetch_assoc();

$net_salary = $employee['salary'] - $employee['deductions'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Payslip</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 30px;
        }

        .payslip {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #243b55;
        }

        .details {
            margin-top: 25px;
            line-height: 2;
        }

        .net {
            background: #eef2f7;
            padding: 15px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #243b55;
            border-radius: 8px;
        }

        button {
            background: #243b55;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="payslip">

    <h1>Payroll Management System</h1>
    <h2>Employee Payslip</h2>

    <div class="details">
        <p><strong>Employee ID:</strong> <?php echo $employee['employee_id']; ?></p>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($employee['full_name']); ?></p>
        <p><strong>Department:</strong> <?php echo htmlspecialchars($employee['department']); ?></p>
        <p><strong>Hire Date:</strong> <?php echo $employee['hire_date']; ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($employee['status']); ?></p>
        <hr>
        <p><strong>Basic Salary:</strong> <?php echo number_format($employee['salary'], 2); ?></p>
        <p><strong>Deductions:</strong> <?php echo number_format($employee['deductions'], 2); ?></p>
    </div>

    <div class="net">
        Net Salary: <?php echo number_format($net_salary, 2); ?>
    </div>

    <br>
    <button onclick="window.print()">Print Payslip</button>

</div>

</body>
</html>
