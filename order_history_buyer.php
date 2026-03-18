<?php
// Include configuration file and start session
@include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link  -->
    <link rel="stylesheet" href="style1.css">
    <!-- Internal CSS for table styling -->
    <style>
    .display-order-table table {
        width: 100%;
        text-align: center;
        
    }
    .display-order-table table thead th {
        padding: 5px;
        font-size: 1.5rem;
        background-color: var(--black);
        color: var(--white);
    }
    .display-order-table table td {
        padding: 5px;
        font-size: 2rem;
        color: var(--black);
    }
    .display-order-table table td:first-child {
        padding: 0;
    }
    .display-order-table table tr:nth-child(even) {
        background-color: var(--bg-color);
    }
    .display-order-table .empty {
        margin-bottom: 2rem;
        text-align: center;
        background-color: var(--bg-color);
        color: var(--black);
        font-size: 2rem;
        padding: 1rem;
    }
    .btn{
        margin: 0px 50px;
        width: 200px;
    }
    </style>
</head>
<body>
<?php include 'header2.php'; ?>
<div class="container">
    <section class="display-order-table">
        <table border="1">   
            <thead>
                <th>Product image</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>OrderDate</th>
                <th>Provide Feedback</th>
                
            </thead>
            <tbody>
            <?php
if (isset($_SESSION["user_id"])) {
    $order_id = $_SESSION["user_id"];

    // Query to retrieve order details from the order_seller table
    $order_seller_detail_query = "SELECT image, total_price, quantity, OrderDate FROM order_seller WHERE order_id = '$order_id'";
    $order_seller_detail_result = mysqli_query($conn, $order_seller_detail_query);

    if ($order_seller_detail_result && mysqli_num_rows($order_seller_detail_result) > 0) {
        // Loop through each order detail and display them
        while ($order_seller_detail_row = mysqli_fetch_assoc($order_seller_detail_result)) {
            echo "<tr>";
            echo "<td><img src='uploaded_img/" . $order_seller_detail_row['image'] . "' height='100' alt=''></td>"; // Display image
            echo "<td>" . $order_seller_detail_row['quantity'] . "</td>";
            echo "<td>" . $order_seller_detail_row['total_price'] . "</td>"; // Display timestamp
            echo "<td> " . $order_seller_detail_row['OrderDate'] . "</td>"; // Display timestam
            echo "<td><a href='ratings.php?image=" . $order_seller_detail_row['image'] . "' class='btn' name='rating'>Feedback</a></td>"; // Display feedback button
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No orders found for this buyer.</td></tr>";
    }
}
?>

                



            </tbody>
        </table>
    </section>
</div>
</body>
</html>
