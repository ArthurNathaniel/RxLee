<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $email_or_phone = trim($_POST['email_or_phone']);
    $password = trim($_POST['password']);

    if (empty($email_or_phone) || empty($password)) {
        $message = "Email/Phone and Password are required!";
    } else {

        // Check if user exists by email or phone
        $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ? OR phone = ?");
        $stmt->bind_param("ss", $email_or_phone, $email_or_phone);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $customer = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $customer['password'])) {

                // Set session
                $_SESSION['customer_id'] = $customer['id'];
                $_SESSION['customer_name'] = $customer['name'];

                echo "<script>alert('Login successful!'); window.location='dashboard.php';</script>";
                exit();

            } else {
                $message = "Incorrect password!";
            }

        } else {
            $message = "Account not found!";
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
    <title>Customer Login</title>

    <style>
        body {
            font-family: Arial;
            background: #f8f8f8;
        }
        .container {
            width: 350px;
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
            border: 1px solid #ddd;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        h2 { text-align: center; }
        .show-pass {
            margin-top: 5px;
            display: flex;
            align-items: center;
        }
        .show-pass input {
            width: auto;
            margin-right: 5px;
        }
        .link {
            text-align: center;
            margin-top: 10px;
        }
        .link a {
            text-decoration: none;
            color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Login</h2>

    <form method="POST">

        <input type="text" name="email_or_phone" placeholder="Email or Phone" required>

        <input type="password" id="password" name="password" placeholder="Password" required>

        <div class="show-pass">
            <input type="checkbox" onclick="togglePassword()"> Show Password
        </div>

        <button type="submit" name="login">Login</button>

        <div class="link">
            <a href="customer_signup.php">Create an account</a>
        </div>

    </form>
</div>

<script>
    function togglePassword() {
        var pass = document.getElementById("password");
        pass.type = pass.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
