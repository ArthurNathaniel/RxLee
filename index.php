<?php
session_start();
include 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// Fetch categories
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

// Fetch min/max prices for slider limits
$price_result = $conn->query("SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM products WHERE stock>0");
$price_data = $price_result->fetch_assoc();
$min_price_db = (int)$price_data['min_price'];
$max_price_db = (int)$price_data['max_price'];

// Filter values
$min_price_val = isset($_GET['min_price']) ? (int)$_GET['min_price'] : $min_price_db;
$max_price_val = isset($_GET['max_price']) ? (int)$_GET['max_price'] : $max_price_db;

// Prepare WHERE clause
$where = "WHERE stock > 0";
$params = [];
$types = "";

if (!empty($_GET['category'])) {
    $where .= " AND category_id = ?";
    $params[] = $_GET['category'];
    $types .= "i";
}

$where .= " AND price BETWEEN ? AND ?";
$params[] = $min_price_val;
$params[] = $max_price_val;
$types .= "ii";

// Fetch products
$sql = "SELECT p.*, c.category_name FROM products p 
        JOIN categories c ON p.category_id = c.id 
        $where 
        ORDER BY p.product_name ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/base.css">
    <style>
             body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .filter {
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 8px 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 20px;
        }

        .product {
            background: white;
            padding: 15px;
       
            /* box-shadow: 0 0 8px #ccc; */
            text-align: center;
            position: relative;
        }

        .product img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            border-radius: 5px;
        }

        .product h3 {
            margin: 10px 0 5px 0;
        }

        .product p {
            margin: 5px 0;
        }

        .buttons {
            display: flex;
            justify-content: space-around;
            margin-top: 10px;
        }

        .wishlist,
        .cart {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .wishlist {
            background: #e74c3c;
            color: white;
        }

        .cart {
            background: #27ae60;
            color: white;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            position: relative;
        }

        .close {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 20px;
            cursor: pointer;
        }

        /* Dual range slider */
        .range-slider {
            position: relative;
            width: 200px;
        }

        .range-slider input[type=range] {
            position: absolute;
            pointer-events: none;
            -webkit-appearance: none;
            width: 100%;
            height: 5px;
            background: transparent;
        }

        .range-slider input[type=range]::-webkit-slider-thumb {
            pointer-events: all;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #2980b9;
            border: none;
            cursor: pointer;
            -webkit-appearance: none;
        }

        .slider-track {
            position: absolute;
            height: 5px;
            border-radius: 5px;
            background: #2980b9;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
        }

        .slider-labels {
            font-size: 14px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'?>
     <div class="container">

        <h2>Shop Products</h2>

        <!-- Filter Form -->
        <form method="GET" class="filter">
            <select name="category">
                <option value="">--All Categories--</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <!-- <div class="range-slider">
            <div class="slider-labels">Price Range: GHS <span id="minVal"><?php echo $min_price_val; ?></span> - GHS <span id="maxVal"><?php echo $max_price_val; ?></span></div>
            <div class="slider-track" id="sliderTrack"></div>
            <input type="range" id="minPrice" name="min_price" min="<?php echo $min_price_db; ?>" max="<?php echo $max_price_db; ?>" value="<?php echo $min_price_val; ?>">
            <input type="range" id="maxPrice" name="max_price" min="<?php echo $min_price_db; ?>" max="<?php echo $max_price_db; ?>" value="<?php echo $max_price_val; ?>">
        </div> -->

            <button type="submit">Filter</button>
        </form>

        <!-- Products Grid -->
        <div class="products">
            <?php while ($prod = $products->fetch_assoc()): ?>
                <div class="product">
                    <img src="./admin/uploads/products/<?php echo $prod['image']; ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
                    <h3><?php echo htmlspecialchars($prod['product_name']); ?></h3>
                    <p><strong>GHS <?php echo number_format($prod['price'], 2); ?></strong></p>
                    <p>Stock: <?php echo $prod['stock']; ?></p>
                    <button onclick='openModal(<?php echo json_encode($prod['description']); ?>)'>View Description</button>

                    <div class="buttons">
                        <form method="POST" action="wishlist.php" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                            <button type="submit" class="wishlist"><i class="fa fa-heart"></i> Wishlist</button>
                        </form>

                        <form method="POST" action="cart.php" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                            <button type="submit" class="cart"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </div>

    <!-- Description Modal -->
    <div id="descModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modalDesc"></div>
        </div>
    </div>

    <script>
        const minSlider = document.getElementById('minPrice');
        const maxSlider = document.getElementById('maxPrice');
        const minVal = document.getElementById('minVal');
        const maxVal = document.getElementById('maxVal');
        const sliderTrack = document.getElementById('sliderTrack');

        function updateSliderTrack() {
            const minPercent = ((minSlider.value - minSlider.min) / (minSlider.max - minSlider.min)) * 100;
            const maxPercent = ((maxSlider.value - maxSlider.min) / (maxSlider.max - maxSlider.min)) * 100;
            sliderTrack.style.left = minPercent + "%";
            sliderTrack.style.width = (maxPercent - minPercent) + "%";
        }

        minSlider.addEventListener('input', () => {
            if (parseInt(minSlider.value) > parseInt(maxSlider.value)) {
                minSlider.value = maxSlider.value;
            }
            minVal.textContent = minSlider.value;
            updateSliderTrack();
        });

        maxSlider.addEventListener('input', () => {
            if (parseInt(maxSlider.value) < parseInt(minSlider.value)) {
                maxSlider.value = minSlider.value;
            }
            maxVal.textContent = maxSlider.value;
            updateSliderTrack();
        });

        // Initialize track
        updateSliderTrack();

        function openModal(description) {
            document.getElementById("modalDesc").innerHTML = description;
            document.getElementById("descModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("descModal").style.display = "none";
        }
        window.onclick = function(event) {
            var modal = document.getElementById("descModal");
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>

</html>