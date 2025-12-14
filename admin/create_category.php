<?php
session_start();
include 'db.php';

// Only logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['add_category'])) {
    $category = trim($_POST['category']);

    if (empty($category)) {
        $message = "Category name is required.";
    } else {
        // CHECK FOR DUPLICATE
        $check = $conn->prepare("SELECT id FROM categories WHERE category_name = ?");
        $check->bind_param("s", $category);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Category already exists!";
        } else {
            // INSERT NEW CATEGORY
            $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->bind_param("s", $category);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Category added successfully!');
                        window.location='create_category.php';
                      </script>";
                exit();
            } else {
                $message = "Something went wrong. Try again.";
            }
        }
    }

    // Show error alert
    if (!empty($message)) {
        echo "<script>alert('$message');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; }
        .container {
            width: 450px; background: white; margin: 60px auto;
            padding: 25px; border-radius: 8px; box-shadow: 0 0 10px #ccc;
        }
        input {
            width: 100%; padding: 12px; margin-top: 10px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            width: 100%; padding: 12px; margin-top: 15px;
            background: #27ae60; color: white; border: none;
            border-radius: 5px; cursor: pointer;
        }
        h2 { text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Category</h2>

    <form method="POST">
        <input type="text" name="category" placeholder="Enter Category Name" required>
        <button type="submit" name="add_category">Add Category</button>
    </form>
</div>

</body>
</html>
