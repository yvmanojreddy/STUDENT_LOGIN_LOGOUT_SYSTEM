<?php
include "db.php";
$student_id = $_POST['student_id'];

$sql = "UPDATE logs SET logout_time = NOW() WHERE student_id = '$student_id' AND logout_time IS NULL LIMIT 1";
$conn->query($sql);
echo "Logged out successfully.";
?>
