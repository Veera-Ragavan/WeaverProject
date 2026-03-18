<!-- order_processing.php -->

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

// Handle order processing actions (mark as shipped, mark as delivered, etc.)

// Fetch orders related to the products of the logged-in seller
$sql = "SELECT orders.*, products.product_name 
        FROM orders 
        JOIN products ON orders.product_id = products.product_id 
        WHERE products.seller_id = '$seller_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Your Orders</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<h3>Order ID: " . $row["order_id"] . "</h3>";
        echo "<p>Product: " . $row["product_name"] . "</p>";
        echo "<p>Quantity: " . $row["quantity"] . "</p>";
        echo "<p>Total Price: $" . $row["total_price"] . "</p>";
        // Additional order details can be displayed here

        // Example: Add buttons or links to mark orders as shipped or delivered
        echo "<form method='post' action='process_order.php'>";
        echo "<input type='hidden' name='order_id' value='" . $row["order_id"] . "'>";
        echo "<button type='submit' name='mark_shipped'>Mark as Shipped</button>";
        echo "<button type='submit' name='mark_delivered'>Mark as Delivered</button>";
        echo "</form>";

        echo "</div>";
    }
} else {
    echo "<p>No orders found.</p>";
}

// Close the database connection
$conn->close();

// Include footer
include("footer.php");
?>
