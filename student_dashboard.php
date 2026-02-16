<?php
session_start();
include "db.php";

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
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
            font-size: 24px;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .container {
            margin: 50px auto;
            max-width: 600px;
            background-color: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .container h2 {
            margin-bottom: 10px;
            color: #007bff;
        }

        .container p {
            margin-bottom: 30px;
            font-size: 18px;
        }

        .info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            font-size: 16px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>Student Dashboard</h1>
    <a href="student_logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <h2>Welcome, <?= htmlspecialchars($student_name) ?>!</h2>
    <div class="info">
        <p><strong>Student ID:</strong> <?= htmlspecialchars($student_id) ?></p>
    </div>
    <p>You are now logged in to your student dashboard.</p>
</div>

</body>
</html>
