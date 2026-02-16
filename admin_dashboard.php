<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        .navbar {
            background-color: #343a40;
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            font-size: 22px;
        }

        .navbar .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
            color: #007bff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .status-active {
            color: green;
            font-weight: bold;
        }

        .status-loggedout {
            color: #888;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar .actions {
                flex-wrap: wrap;
                margin-top: 10px;
            }

            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>Admin Dashboard</h1>
    <div class="actions">
        <a href="attendance.php" class="btn">View Attendance Summary</a>
        <a href="attendance.php" class="btn">Attendance Report</a>
        <a href="admin_logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Student Login/Logout Logs</h2>

    <table>
        <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Login Time</th>
            <th>Logout Time</th>
            <th>Status</th>
        </tr>
        <?php
        $sql = "SELECT logs.*, students.name FROM logs
                INNER JOIN students ON logs.student_id = students.student_id
                ORDER BY login_time DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $status = $row['logout_time']
                    ? "<span class='status-loggedout'>Logged Out</span>"
                    : "<span class='status-active'>Active</span>";
                echo "<tr>
                        <td>{$row['student_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['login_time']}</td>
                        <td>" . ($row['logout_time'] ?? "—") . "</td>
                        <td>{$status}</td>
                      </tr>";
            endwhile;
        else:
            echo "<tr><td colspan='5'>No login records found.</td></tr>";
        endif;
        ?>
    </table>
</div>

</body>
</html>
