<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Homepage</title>
    <style>
        /* CSS styles for product listing */
        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .product {
            border: 1px solid #ccc;
            padding: 20px;
            width: 200px;
        }
        .product img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    <h1>Welcome to the Buyer's Homepage</h1>

    <!-- Display products -->
    <div class="product-list">
        <?php
        // Check if the cart session variable is set
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }

        // Display products from the database
        // Replace this section with your product retrieval logic
        for ($i = 1; $i <= 10; $i++) { // Example: Displaying 10 dummy products
        ?>
            <div class="product">
                <img src="product_<?php echo $i; ?>.jpg" alt="Product Image">
                <h2>Product <?php echo $i; ?></h2>
                <p>Description: Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                <p>$<?php echo rand(10, 100); ?></p>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $i; ?>">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        <?php
        }
        ?>
    </div>

    <!-- View Cart -->
    <div>
        <h2>Cart</h2>
        <p>Number of items in cart: <?php echo count($_SESSION["cart"]); ?></p>
        <a href="view_cart.php">View Cart</a>
    </div>
</body>
</html>
