<?php
session_start();
include "db.php";

// Ensure the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$logout_time = date('Y-m-d H:i:s');

// Update the latest log with logout time
// Find the most recent login log without a logout time
$sql = "UPDATE logs SET logout_time = '$logout_time'
        WHERE student_id = '$student_id' AND logout_time IS NULL
        ORDER BY login_time DESC LIMIT 1";
$conn->query($sql);

// Destroy session
session_unset();
session_destroy();

header("Location: student_login.php");
exit;
