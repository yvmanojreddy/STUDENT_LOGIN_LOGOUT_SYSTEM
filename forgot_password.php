<?php
session_start();
include 'db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $role = $_POST['role'];
    $email = $_POST['email'];

    $table = $role === 'admin' ? 'admin' : 'students';
    $sql = "SELECT * FROM $table WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows) {
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_role'] = $role;
        header("Location: reset_password.php");
        exit;
    } else {
        $msg = "<span style='color: red;'>Email not found.</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 24px;
        }
        label, select, input {
            display: block;
            width: 100%;
            font-size: 14px;
        }
        select, input[type="email"] {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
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
    </style>
</head>
<body>

<div class="container">
    <h2>Forgot Password</h2>
    <form method="POST">
        <label for="role">Role:</label>
        <select name="role" id="role" required>
            <option value="admin">Admin</option>
            <option value="student">Student</option>
        </select>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <button type="submit">Continue</button>
    </form>
    <p><?= $msg ?></p>
</div>

</body>
</html>
