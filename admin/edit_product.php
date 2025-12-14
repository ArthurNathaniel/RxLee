<?php
session_start();
include 'db.php';

// Only logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// GET PRODUCT ID
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid product ID!'); window.location='view_products.php';</script>";
    exit();
}

$product_id = $_GET['id'];

// FETCH PRODUCT
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Product not found!'); window.location='view_products.php';</script>";
    exit();
}

$product = $result->fetch_assoc();

// FETCH CATEGORIES
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

$message = "";

// Handle Update
if (isset($_POST['update_product'])) {

    $name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);
    $description = $_POST['description']; // Quill HTML content

    if (empty($name) || empty($category) || empty($price) || empty($stock)) {
        $message = "All required fields must be filled.";
    } else {

        // Handle Image Upload
        $image_name = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            $target_dir = "uploads/products/";
            $image_name = time() . "_" . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;
            move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        }

        if (empty($message)) {
            // UPDATE PRODUCT QUERY
            $stmt = $conn->prepare("
                UPDATE products 
                SET category_id = ?, product_name = ?, price = ?, stock = ?, description = ?, image = ?
                WHERE id = ?
            ");

            $stmt->bind_param(
                "isdissi",
                $category,
                $name,
                $price,
                $stock,
                $description,
                $image_name,
                $product_id
            );

            if ($stmt->execute()) {
                echo "<script>alert('Product updated successfully!'); window.location='view_products.php';</script>";
                exit();
            } else {
                $message = "Something went wrong!";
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
    <title>Edit Product</title>
    <!-- QUILL CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        body { font-family: Arial; background: #f0f0f0; }
        .container {
            width: 650px; background: white; margin: 40px auto;
            padding: 25px; border-radius: 8px; 
            box-shadow: 0 0 10px #ccc;
        }
        input, select {
            width: 100%; padding: 10px; margin-top: 10px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            width: 100%; padding: 12px; margin-top: 20px;
            background: #2980b9; color: white; border: none;
            border-radius: 5px; cursor: pointer;
        }
        h2 { text-align: center; }
        .image-preview { margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Current Image:</label><br>
        <img src="uploads/products/<?php echo $product['image']; ?>" width="100" class="image-preview"><br><br>

        <label>Change Image:</label>
        <input type="file" name="image" accept="image/*">

        <label>Product Name:</label>
        <input type="text" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>

        <label>Select Category:</label>
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <?php while ($row = $categories->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>" 
                    <?php echo ($row['id'] == $product['category_id']) ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars($row['category_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Price (GHS):</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

        <label>Stock:</label>
        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>

        <label>Description:</label>
        <div id="editor" style="height: 150px; background: white;"></div>

        <input type="hidden" name="description" id="description">

        <button type="submit" name="update_product">Update Product</button>
    </form>
</div>

<!-- QUILL JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quill = new Quill('#editor', { theme: 'snow' });

    // Load existing HTML safely
    var description = `<?php echo str_replace('`', '\`', $product['description']); ?>`;
    quill.root.innerHTML = description;

    // Remove unnecessary <p> if it’s just one paragraph
    if (quill.getText().trim() && quill.getText().trim() === quill.root.innerText.trim()) {
        quill.root.innerHTML = quill.root.innerText;
    }

    // Save Quill content before submit
    document.querySelector("form").onsubmit = function () {
        document.getElementById("description").value = quill.root.innerHTML;
    };
</script>

</body>
</html>
