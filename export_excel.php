<?php
include 'db.php';
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=attendance_export.xls");

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$whereClause = '';

if (!empty($from) && !empty($to)) {
    $whereClause = "WHERE login_time BETWEEN '$from 00:00:00' AND '$to 23:59:59'";
}

$query = "SELECT logs.*, students.name,
                 TIMESTAMPDIFF(MINUTE, login_time, logout_time) as session_minutes
          FROM logs
          INNER JOIN students ON logs.student_id = students.student_id
          $whereClause ORDER BY login_time DESC";

$result = $conn->query($query);

echo "<table border='1'>";
echo "<tr><th>Student ID</th><th>Name</th><th>Login</th><th>Logout</th><th>Duration (min)</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['student_id']}</td><td>{$row['name']}</td><td>{$row['login_time']}</td><td>" . ($row['logout_time'] ?? '—') . "</td><td>" . ($row['session_minutes'] ?? '—') . "</td></tr>";
}
echo "</table>";
?>
