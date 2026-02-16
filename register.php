<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // 'student' or 'admin'

    // Check if user_id or email already exists
    $check = $conn->prepare("SELECT * FROM users WHERE user_id = ? OR email = ?");
    $check->bind_param("ss", $user_id, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "User ID or Email already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (user_id, name, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $user_id, $name, $email, $password, $role);

        if ($stmt->execute()) {
            echo "User registered successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>

<!-- Registration Form -->
<form method="POST">
    <h2>User Registration</h2>
    User ID: <input type="text" name="user_id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Role:
    <select name="role" required>
        <option value="student">Student</option>
        <option value="admin">Admin</option>
    </select><br><br>
    <button type="submit">Register</button>
</form>
