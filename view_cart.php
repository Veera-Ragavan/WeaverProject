<?php
session_start();

// Initialize the cart if it's not set
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Check if the cart is empty
if (empty($_SESSION["cart"])) {
    echo "Your cart is empty.";
} 
    else {
        // Connect to your database and fetch product details based on the product IDs in the cart
        // Replace this section with your database connection and query
    
        // Example MySQL database connection
        $conn = mysqli_connect("localhost", "root", "", "weaveradmin");
    
        // Check connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    
        // Fetch product details from the database
        $cart_product_ids = implode(",", $_SESSION["cart"]);
        $sql = "SELECT * FROM products WHERE id IN ($cart_product_ids)";
        $result = mysqli_query($conn, $sql);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cart</title>
    <style>
        /* CSS styles for product display */
        .product {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .product img {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>
<body>
    <h1>Your Shopping Cart</h1>

    <!-- Display products in the cart -->
    <?php foreach ($_SESSION["cart"] as $product_id): ?>
        <?php
        // Find the product in the database based on the product ID
        $product = array_filter($products, function($item) use ($product_id) {
            return $item["id"] == $product_id;
        });

        // If product is found, display its details
        if (!empty($product)) {
            $product = reset($product);
        ?>
            <div class="product">
                <img src="<?php echo $product["image"]; ?>" alt="Product Image">
                <div>
                    <h2><?php echo $product["name"]; ?></h2>
                    <p><?php echo $product["description"]; ?></p>
                    <p>$<?php echo $product["price"]; ?></p>
                </div>
            </div>
        <?php } ?>
    <?php endforeach; ?>
</body>
</html>

