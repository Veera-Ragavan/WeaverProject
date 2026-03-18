<!-- product_management.php -->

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

// Handle product management actions (add, edit, delete)

// Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_product"])) {
    // Handle adding a new product to the database
    $product_name = $_POST["product_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];

    // Additional validation and sanitation may be needed

    // Example SQL query to insert a new product
    $sql = "INSERT INTO products (seller_id, product_name, description, price)
            VALUES ('$seller_id', '$product_name', '$description', '$price')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Product added successfully!</p>";
    } else {
        echo "<p>Error adding product: " . $conn->error . "</p>";
    }
}

// Fetch the seller's products for display
$sql = "SELECT * FROM products WHERE seller_id = '$seller_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Your Products</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<h3>" . $row["product_name"] . "</h3>";
        echo "<p>Description: " . $row["description"] . "</p>";
        echo "<p>Price: $" . $row["price"] . "</p>";
        // Additional product details can be displayed here
        echo "<img src='" . $row["images"] . "' alt='Product Image' style='max-width: 200px;'>";
        echo "</div>";
    }
} else {
    echo "<p>No products found.</p>";
}

// Close the database connection
$conn->close();

// Include footer
include("footer.php");
?>
