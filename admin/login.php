<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    if (empty($phone) || empty($password)) {
        $message = "Phone and password are required.";
    } else {

        // CHECK IF ADMIN EXISTS
        $stmt = $conn->prepare("SELECT id, name, password FROM admins WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();

            // VERIFY PASSWORD
            if (password_verify($password, $row['password'])) {

                // SET SESSION
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_name'] = $row['name'];

                echo "<script>
                        alert('Login successful!');
                        window.location='dashboard.php';
                      </script>";
                exit();
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "Phone number not found!";
        }
    }

    // SHOW ALERT IF ANY ERROR
    if (!empty($message)) {
        $safe_message = addslashes($message); // prevent JS break
        echo "<script>alert('$safe_message');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/base.css">
    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
        }

        .container {
            width: 400px;
            background: white;
            margin: 80px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px #ccc;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Admin Login</h2>

        <form method="POST">
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>

</body>

</html>