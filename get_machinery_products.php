<?php
// Include your database connection
@include 'config.php';

// Query to retrieve machinery products from the database
$select_machinery_products = mysqli_query($conn, "SELECT * FROM products WHERE category = 'machinery'");

// Initialize an empty array to store the products
$products = array();

// Check if there are products
if(mysqli_num_rows($select_machinery_products) > 0) {
    // Fetch each product and add it to the products array
    while($row = mysqli_fetch_assoc($select_machinery_products)) {
        $products[] = array(
            'name' => $row['name'],
            'price' => $row['price'],
            'image' => $row['image']
        );
    }
}

// Return products array as JSON
echo json_encode($products);
?>
