<?php
session_start();
include 'db.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$role = $_SESSION['reset_role'];
$table = $role === 'admin' ? 'admin' : 'students';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $sql = "UPDATE $table SET password=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $newpass, $email);
    $stmt->execute();

    session_destroy();
    echo "Password updated. <a href='index.php'>Login here</a>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head><title>Reset Password</title></head>
<body>
<h2>Reset Password for <?= ucfirst($role) ?></h2>
<form method="POST">
    New Password: <input type="password" name="new_password" required><br><br>
    <button type="submit">Reset</button>
</form>
</body>
</html>
