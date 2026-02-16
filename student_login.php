<?php
session_start();
include "db.php";

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Start session
            $_SESSION['student_id'] = $student_id;
            $_SESSION['student_name'] = $row['name'];

            // Log the login time
            $login_time = date('Y-m-d H:i:s');
            $log_stmt = $conn->prepare("INSERT INTO logs (student_id, login_time) VALUES (?, ?)");
            $log_stmt->bind_param("ss", $student_id, $login_time);
            $log_stmt->execute();

            header("Location: student_dashboard.php"); // Redirect to the correct dashboard
            exit;
        } else {
            $error_message = "<p style='color: red;'>Incorrect password.</p>";
        }
    } else {
        $error_message = "<p style='color: red;'>Student not found.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 300px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        p {
            text-align: center;
            margin-top: 15px;
        }
        a {
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <form method="POST">
            <h2>Student Login</h2>

            <label for="student_id">Student ID:</label>
            <input type="text" name="student_id" id="student_id" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Login</button>

            <?= $error_message ?>
        </form>
        <div>
           <p><a href="forgot_password.php">Forgot Password?</a></p>
        </div>
        <div>
            <p>New student? <a href="student_register.php">Register here</a></p>
    </div>
</body>
</html>
