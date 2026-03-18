<!-- index_seller.php -->

<?php
// Check if the user is logged in and is a seller (you may need to adapt this based on your login mechanism)
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "seller") {
    header("Location: login.php");
    exit();
}

// Include necessary files and database connection
include("protect_page.php"); // A file to protect the page, ensuring the user is logged in
include("header.php"); // Include a header file with common elements

?>

<div>
    <h2> Post Products Form</h2>
    <a href="post_product.php">Posted Products Form</a>
</div>


<div>
    <h2>Your Posted Products</h2>
    <a href="view_products_seller.php">View Posted Products</a>
</div>

<div>
    <h2>Your Orders</h2>
    <a href="view_orders_seller.php">View Orders</a>
</div>

<div>
    <h2>Your Profile</h2>
    <a href="profile_seller.php">View/Edit Profile</a>
</div>

<?php
include("footer.php"); // Include a footer file with common elements
?>
