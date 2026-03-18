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
    <title>Seller Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link  -->
    <link rel="stylesheet" href="style1.css">
    <!-- Internal CSS for table styling -->
    <style>
        body .table{
            overflow-x: scroll;
            overflow-y: hidden;
        }
    .table table {
        width: 100%;
        text-align: center;
        margin: 0px 0px;
    }
    .table table thead th {
        padding: 1.5rem;
        font-size: 1.5rem;
        background-color: var(--black);
        color: var(--white);
    }
    .table table td {
        padding: 1.5rem;
        font-size: 1.5rem;
        color: var(--black);
    }
    .display-product-table table td:first-child {
        padding: 0;
    }
    .table table tr:nth-child(even) {
        background-color: var(--bg-color);
    }
    .table .empty {
        margin-bottom: 2rem;
        text-align: center;
        background-color: var(--bg-color);
        color: var(--black);
        font-size: 2rem;
        padding: 1.5rem;
    }
    </style>
</head>
<body>
<?php include 'header1.php'; ?>
<div class="container">
    <section class="table">
        <table border="1">   
            <thead>
                <th>Order ID</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Method</th>
                <th>Address</th>
                <th>State</th> 
                <th>Payment Status</th>     
                <th colspan="15">Total Product Quantity and Price </th>
            </thead>
            <tbody>
            <?php
if (isset($_SESSION["user_id"])) {
    $seller_id = $_SESSION["user_id"];

    // Query to retrieve distinct order IDs associated with the seller's seller_id
    $order_ids_query = "SELECT DISTINCT order_id FROM order_seller WHERE seller_id = '$seller_id'";
    $order_ids_result = mysqli_query($conn, $order_ids_query);

    if ($order_ids_result && mysqli_num_rows($order_ids_result) > 0) {
        // Loop through each distinct order ID
        while ($order_id_row = mysqli_fetch_assoc($order_ids_result)) {
            $order_id = $order_id_row['order_id'];

            // Query to retrieve order details for the current order ID
            $order_query = "SELECT * FROM `order` WHERE order_id = '$order_id' ";
            $order_result = mysqli_query($conn, $order_query);

            if ($order_result && mysqli_num_rows($order_result) > 0) {
                $order_row = mysqli_fetch_assoc($order_result);

                // Display order details
                echo "<tr>";
                echo "<td>" . $order_row['order_id'] . "</td>";
                echo "<td>" . $order_row['name'] . "</td>";
                echo "<td>" . $order_row['number'] . "</td>";
                echo "<td>" . $order_row['email'] . "</td>";
                echo "<td>" . $order_row['method'] . "</td>";
                echo "<td>" . $order_row['flat'] . ", " . $order_row['street'] . ", " . $order_row['city'] . "</td>";
                echo "<td>" . $order_row['state'] . "</td>";

                // Query to retrieve order details for the order ID and seller ID
                $order_seller_detail_query = "SELECT payment_status, image, quantity, total_price, OrderDate FROM order_seller WHERE order_id = '$order_id' AND seller_id = '$seller_id'";
                $order_seller_detail_result = mysqli_query($conn, $order_seller_detail_query);
                if ($order_seller_detail_result && mysqli_num_rows($order_seller_detail_result) > 0) {
                
                    while ($order_seller_detail_row = mysqli_fetch_assoc($order_seller_detail_result)) {
                        echo "<td>" . $order_seller_detail_row['payment_status'] . "</td>";
                        echo "<td><img src='uploaded_img/" . $order_seller_detail_row['image'] . "' height='100' alt=''></td>";
                        echo "<td>Quantity: " . $order_seller_detail_row['quantity'] . "</td>";
                        echo "<td>Rs:" . $order_seller_detail_row['total_price'] . "</td>";
                        echo "<td>" . $order_seller_detail_row['OrderDate'] . "</td>";
                    }
                } else {
                    echo "<td colspan='4'>No details found for this order.</td>";
                }
                echo "</tr>";
                
            } else {
                echo "<tr><td colspan='9'>No orders found for this seller.</td></tr>";
            }
        }
    } else {
        echo "<tr><td colspan='9'>No orders found for this seller.</td></tr>";
    }
} else {
    echo "<tr><td colspan='9'>User not logged in.</td></tr>";
}
?>

</tbody>
</table>
</section>
</div>
</body>
</html>