<?php
$conn = new mysqli("sql301.infinityfree.com", "if0_41674856", "joshdomain007", "if0_41674856_mcq_test");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>