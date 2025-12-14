<?php
session_start();
include 'db.php';

// Only logged-in admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch categories for dropdown filter
$category_result = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

// Fetch all products
$sql = "
    SELECT products.*, categories.category_name 
    FROM products 
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC
";
$products = $conn->query($sql);

// Function to truncate description (50 words)
function shortText($text, $limit = 1) {
    $words = explode(" ", strip_tags($text)); // remove HTML tags
    if (count($words) > $limit) {
        return implode(" ", array_slice($words, 0, $limit)) . " ...";
    }
    return $text;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
      <link rel="stylesheet" href="../css/base.css">
    <style>
        body { font-family: Arial; background: #f0f0f0; }
      
  
        img {
            width: 60px; height: 60px; object-fit: cover; border-radius: 6px;
        }
        .search-box, .filter-box {
            width: 300px; padding: 10px; margin-right: 10px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        .edit-btn, .view-btn {
            padding: 6px 12px; border: none; border-radius: 5px;
            cursor: pointer; color: white;
        }
        .edit-btn { background: #27ae60; }
        .view-btn { background: #8e44ad; }

        /* MODAL */
        .modal {
            display: none; position: fixed; top: 0; left: 0;
            width: 100%; height: 100%; background: rgba(0,0,0,0.6);
            justify-content: center; align-items: center;
        }
        .modal-content {
            width: 600px; background: white; padding: 20px;
            border-radius: 8px;
            max-height: 80%; overflow-y: auto;
        }
        .close {
            float: right; font-size: 22px; cursor: pointer;
            color: #c0392b;
        }
    </style>

    <script>
        function searchTable() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let table = document.getElementById("productTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let rowText = tr[i].textContent.toLowerCase();
                tr[i].style.display = rowText.includes(input) ? "" : "none";
            }
        }

        function filterCategory() {
            let selected = document.getElementById("categoryFilter").value;
            let table = document.getElementById("productTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let category = tr[i].getAttribute("data-category");
                tr[i].style.display = (selected === "" || selected === category) ? "" : "none";
            }
        }

        // Open modal
        function openModal(fullText) {
            document.getElementById("modalBody").innerHTML = fullText;
            document.getElementById("myModal").style.display = "flex";
        }

        // Close modal
        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }
    </script>
</head>
<body>

<div class="all_page">

    <h2>All Products</h2>

<div class="forms_groups">
       <div class="forms">
     <input type="text" id="searchInput" class="search-box" onkeyup="searchTable()" placeholder="Search products...">
   </div>

  <div class="forms">
      <select id="categoryFilter" class="filter-box" onchange="filterCategory()">
        <option value="">All Category</option>
        <?php while ($row = $category_result->fetch_assoc()): ?>
            <option value="<?php echo $row['category_name']; ?>">
                <?php echo $row['category_name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
  </div>
</div>

    <table id="productTable">
        <tr>
            <th>Image</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price (GHS)</th>
            <th>Stock</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php while ($p = $products->fetch_assoc()): ?>
        <tr data-category="<?php echo $p['category_name']; ?>">

            <td>
                <img src="uploads/products/<?php echo $p['image']; ?>" alt="">
            </td>

            <td><?php echo $p['product_name']; ?></td>
            <td><?php echo $p['category_name']; ?></td>
            <td><?php echo number_format($p['price'], 2); ?></td>
            <td><?php echo $p['stock']; ?></td>

            <td style="max-width:250px;">
                <?php echo shortText($p['description']); ?>
            </td>

            <td>
                <!-- VIEW BUTTON -->
                <button class="view-btn" onclick='openModal(`<?php echo htmlspecialchars($p["description"]); ?>`)'>
                    View
                </button>

                <!-- EDIT BUTTON -->
                <a href="edit_product.php?id=<?php echo $p['id']; ?>">
                    <button class="edit-btn">Edit</button>
                </a>
            </td>

        </tr>
        <?php endwhile; ?>
    </table>

</div>

<!-- MODAL -->
<div id="myModal" class="modal" onclick="closeModal()">
    <div class="modal-content" onclick="event.stopPropagation();">
        <span class="close" onclick="closeModal()">&times;</span>
        <div id="modalBody"></div>
    </div>
</div>

</body>
</html>
