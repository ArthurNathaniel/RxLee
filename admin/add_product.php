<?php
session_start();
include 'db.php';

// Only logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Fetch categories
$category_result = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

if (isset($_POST['add_product'])) {

    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);
    $description = trim($_POST['description']); // from hidden input

    // Validation
    if (empty($product_name) || empty($category) || empty($price) || empty($stock)) {
        $message = "All fields except description are required.";
    } else {

        // Duplicate Check
        $check = $conn->prepare("SELECT id FROM products WHERE product_name = ?");
        $check->bind_param("s", $product_name);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Product name already exists!";
        } else {

            // Handle Image Upload
            $image_name = "";
            if (!empty($_FILES['image']['name'])) {
                $target_dir = "uploads/products/";
                $image_name = time() . "_" . basename($_FILES["image"]["name"]);
                $target_file = $target_dir . $image_name;

                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $message = "Failed to upload image.";
                }
            }

            if (empty($message)) {

                // Insert into DB
                $stmt = $conn->prepare("
                    INSERT INTO products (category_id, product_name, price, stock, description, image)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param("isdiss", $category, $product_name, $price, $stock, $description, $image_name);

                if ($stmt->execute()) {
                    echo "<script>
                        alert('Product added successfully!');
                        window.location='add_product.php';
                    </script>";
                    exit();
                } else {
                    $message = "Something went wrong.";
                }
            }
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
    <title>Add Product</title>

    <!-- QUILL CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <style>
        body { font-family: Arial; background: #f0f0f0; }
        .container {
            width: 600px; background: white; margin: 40px auto;
            padding: 25px; border-radius: 8px; box-shadow: 0 0 10px #ccc;
        }
        input, select {
            width: 100%; padding: 12px; margin-top: 10px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        #editor {
            background: white; height: 200px;
        }
        button {
            width: 100%; padding: 12px; margin-top: 20px;
            background: #27ae60; color: white; border: none;
            border-radius: 5px; cursor: pointer;
        }
        h2 { text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Image:</label>
        <input type="file" name="image" accept="image/*">

        <label>Product Name:</label>
        <input type="text" name="product_name" required>

        <label>Select Category:</label>
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <?php while ($row = $category_result->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['category_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Price (GHS):</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" required>

        <label>Description:</label>
        <div id="editor"></div>

        <!-- Hidden input where we store Quill HTML -->
        <input type="hidden" name="description" id="description">

        <button type="submit" name="add_product">Add Product</button>

    </form>

</div>

<!-- QUILL JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
// Init Quill
var quill = new Quill('#editor', {
    theme: 'snow',
    placeholder: "Write product details..."
});

// On form submit, copy editor html to hidden field
document.querySelector("form").onsubmit = function() {
    document.querySelector("#description").value = quill.root.innerHTML;
};
</script>

</body>
</html>
