<?php
include 'db.php';
$from = $_POST['from_date'] ?? '';
$to = $_POST['to_date'] ?? '';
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Summary</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f4f4f4; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #007BFF; color: white; }
        .filter-form { margin-bottom: 20px; }
        .btn { background: #28a745; color: white; padding: 8px 16px; text-decoration: none; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #218838; }
        .export-link { float: right; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Attendance Report</h2>

    <form method="POST" class="filter-form">
        From: <input type="date" name="from_date" value="<?= $from ?>">
        To: <input type="date" name="to_date" value="<?= $to ?>">
        <button class="btn" type="submit">Filter</button>
    </form>

    <a href="export_excel.php?from=<?= $from ?>&to=<?= $to ?>" class="btn export-link">Export to Excel</a>

    <table>
        <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Login Time</th>
            <th>Logout Time</th>
            <th>Session Duration (min)</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['student_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['login_time']}</td>
                        <td>" . ($row['logout_time'] ?? '—') . "</td>
                        <td>" . ($row['session_minutes'] ?? '—') . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

