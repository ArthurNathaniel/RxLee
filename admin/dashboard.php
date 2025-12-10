<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #eef1f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background: #2980b9;
            padding: 15px;
            color: white;
            text-align: center;
        }
        .container {
            margin: 40px auto;
            width: 600px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .logout-btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #c0392b;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
        }
        .logout-btn:hover {
            background: #e74c3c;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>RxLee Admin Dashboard</h1>
</div>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?> 👋</h2>

    <p style="text-align:center;">You are successfully logged in.</p>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
