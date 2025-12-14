<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_name = $_SESSION['customer_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #2980b9;
            padding: 20px;
            color: white;
            text-align: center;
        }

        .container {
            width: 600px;
            background: white;
            margin: 40px auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px #bbb;
            text-align: center;
        }

        button {
            padding: 12px 20px;
            background: #c0392b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        a {
            color: white;
            text-decoration: none;
        }

        .options a {
            display: block;
            margin-top: 15px;
            padding: 12px;
            border-radius: 6px;
            background: #2980b9;
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .options a:hover {
            background: #1f6692;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($customer_name); ?>!</h2>
    </div>

    <div class="container">
        <h3>Customer Dashboard</h3>
        <p>This is your dashboard. You can add more features here later.</p>

        <div class="options">
            <a href="#">View Orders</a>
            <a href="edit_profile.php">Edit Profile</a>
            <a href="#">Track Deliveries</a>
        </div>

        <button onclick="window.location='logout.php'">Logout</button>
    </div>

</body>
</html>
