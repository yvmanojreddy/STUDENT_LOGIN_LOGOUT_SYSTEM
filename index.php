<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login/Logout Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #f0f4f8, #e9eff5);
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .logo {
            width: 200px;
            margin-top: 30px;
        }

        h1 {
            color: #333;
            font-size: 28px;
            margin: 20px 0 40px;
        }

        .btn {
            display: inline-block;
            margin: 15px;
            padding: 15px 30px;
            font-size: 18px;
            color: white;
            background-color: #007BFF;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .admin-btn {
            background-color: #28a745;
        }

        .admin-btn:hover {
            background-color: #1e7e34;
        }

        .footer {
            margin-top: 50px;
            padding: 20px;
            background-color: #f1f1f1;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <!-- Logo Image -->
    <img src="7372b28b-7fd1-4fb6-bfef-c3ba41f898a4.png" alt="REVA University Logo" class="logo">

    <h1>REVA Student Login/Logout Management System</h1>

    <a class="btn" href="student_login.php">Student Login</a>
    <a class="btn admin-btn" href="admin_dashboard.php">Admin Dashboard</a>

    <div class="footer">
        &copy; <?= date('Y') ?> REVA University. All rights reserved. |
        Contact: <a href="mailto:support@reva.edu.in">support@reva.edu.in</a>
    </div>

</body>
</html>
