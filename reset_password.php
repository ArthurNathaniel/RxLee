<?php
session_start();
include 'db.php';

if (!isset($_SESSION['reset_phone'])) {
    header("Location: forgot_password.php");
    exit();
}

$phone = $_SESSION['reset_phone'];
$message = "";

if (isset($_POST['reset'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Update password
    $stmt = $conn->prepare("UPDATE customers SET password = ? WHERE phone = ?");
    $stmt->bind_param("ss", $password, $phone);
    $stmt->execute();

    // Delete used reset codes
    $conn->query("DELETE FROM password_resets WHERE phone = '$phone'");

    unset($_SESSION['reset_phone']);

    header("Location: login.php?reset=success");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
</head>
<body>

<h2>Reset Password</h2>

<form method="POST">
    <label>Enter New Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="reset">Reset Password</button>
</form>

</body>
</html>
