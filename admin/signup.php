<?php
session_start();
include 'db.php';

$message = "";  

if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name) || empty($phone) || empty($email) || empty($password)) {
        $message = "All fields are required.";
    } else {
        // CHECK DUPLICATES
        $check = $conn->prepare("SELECT id FROM admins WHERE email = ? OR phone = ?");
        $check->bind_param("ss", $email, $phone);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email or Phone already exists!";
        } else {
            // HASH PASSWORD
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // INSERT ADMIN
            $stmt = $conn->prepare("INSERT INTO admins (name, phone, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $phone, $email, $hashed_password);

            if ($stmt->execute()) {

                // SUCCESS → ALERT + REDIRECT TO LOGIN
                echo "<script>
                        alert('Admin created successfully!');
                        window.location.href = 'login.php';
                      </script>";
                exit();

            } else {
                $message = "Something went wrong. Try again.";
            }
        }
    }

    // SHOW ERROR ALERT
    if (!empty($message)) {
        echo "<script>alert('$message');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Signup</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; }
        .container {
            width: 400px; margin: 70px auto; background: white;
            padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px #ccc;
        }
        input {
            width: 100%; padding: 10px; margin-top: 10px;
            border-radius: 5px; border: 1px solid #ddd;
        }
        button {
            width: 100%; padding: 10px; margin-top: 15px;
            background: #27ae60; color: white; border: none;
            border-radius: 5px; cursor: pointer;
        }
        h2 { text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Signup</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="signup">Create Admin</button>
    </form>
</div>

</body>
</html>

