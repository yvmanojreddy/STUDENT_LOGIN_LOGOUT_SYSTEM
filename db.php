<?php
$conn = new mysqli("localhost", "root", "", "Student_login/logout_management_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
