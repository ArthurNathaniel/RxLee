<?php
session_start();
include 'db.php';

// If not logged in, redirect
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id   = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'];

$message = "";

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

// Update Profile
if (isset($_POST['update_profile'])) {

    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']); // optional

    if (empty($name) || empty($phone) || empty($email)) {
        $message = "Name, Phone, and Email cannot be empty!";
    } else {

        // Update query depends on password
        if ($password == "") {
            // No password change
            $stmt = $conn->prepare("
                UPDATE customers SET name = ?, phone = ?, email = ? WHERE id = ?
            ");
            $stmt->bind_param("sssi", $name, $phone, $email, $customer_id);

        } else {
            // Change password also
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                UPDATE customers SET name = ?, phone = ?, email = ?, password = ? WHERE id = ?
            ");
            $stmt->bind_param("ssssi", $name, $phone, $email, $hashed_password, $customer_id);
        }

        if ($stmt->execute()) {

            // Update session name
            $_SESSION['customer_name'] = $name;

            echo "<script>alert('Profile updated successfully!'); window.location='dashboard.php';</script>";
            exit();

        } else {
            $message = "Error updating profile. Email or phone may already exist.";
        }
    }

    if (!empty($message)) {
        echo "<script>alert('$message');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f1f1;
        }
        .container {
            width: 400px;
            background: white;
            margin: 50px auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        h2 { text-align: center; }

        .show-pass {
            margin-top: 8px;
            display: flex;
            align-items: center;
        }
        .show-pass input {
            width: auto;
            margin-right: 5px;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Profile</h2>

    <form method="POST">

        <input type="text" name="name"
               value="<?php echo htmlspecialchars($customer['name']); ?>" required>

        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($customer['phone']); ?>" required>

        <input type="email" name="email"
               value="<?php echo htmlspecialchars($customer['email']); ?>" required>

        <input type="password" id="password" name="password"
               placeholder="New Password (leave empty to keep current)">

        <div class="show-pass">
            <input type="checkbox" onclick="togglePassword()"> Show Password
        </div>

        <button type="submit" name="update_profile">Update Profile</button>

    </form>

    <a class="back-btn" href="dashboard.php">← Back to Dashboard</a>

</div>

<script>
    function togglePassword() {
        var pass = document.getElementById("password");
        pass.type = pass.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
