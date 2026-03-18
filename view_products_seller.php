<!-- view_products_seller.php -->

<?php
// Include protection mechanism to ensure the user is logged in
include("protect_page.php");

// Include header
include("header.php");

// Include database connection
$conn = new mysqli("localhost", "root", "", "weaveradmin"); // Update with your database credentials

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in seller's ID from the session
$seller_id = $_SESSION["user_id"];

// Fetch the products associated with the logged-in seller
$sql = "SELECT * FROM products WHERE seller_id = '$seller_id'";
$result = $conn->query($sql);
$conn->close();
?>
<div class="product-list">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $images = json_decode($row["images"]);
                $first_image = isset($images[0]) ? $images[0] : '';
        ?>
                <div class="product">
                    <img src="<?php echo $first_image; ?>" alt="Product Image">
                    <h2><?php echo $row["product_name"]; ?></h2>
                    <p><?php echo $row["description"]; ?></p>
                    <p><?php echo $row["price"]; ?></p>
                    <p><?php echo $row["category"]; ?></p>
                </div>
        <?php
            }
        } else {
            echo "No products found.";
        }


// Close the database connection


// Include footer
include("footer.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Marketplace</title>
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
            text-align:center;
        }
        .product img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    </body>
    </html>

