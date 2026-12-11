<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM employees WHERE employee_id = $id");
}

header("Location: index.php");
exit;
?>