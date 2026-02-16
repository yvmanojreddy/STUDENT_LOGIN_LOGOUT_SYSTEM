<?php
include "db.php";
$student_id = $_POST['student_id'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE student_id = '$student_id'";
$result = $conn->query($sql);
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $conn->query("INSERT INTO logs (student_id, login_time) VALUES ('$student_id', NOW())");
        echo "Login successful.";
    } else {
        echo "Invalid credentials.";
    }
} else {
    echo "Student not found.";
}
?>
