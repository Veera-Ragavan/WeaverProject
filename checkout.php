<?php

@include 'config.php';
session_start();

if(isset($_POST['order_btn'])){
    $buyer_id = $_SESSION["user_id"];
    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $method = $_POST['method'];
    $flat = $_POST['flat'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    $pin_code = $_POST['pin_code'];

    // Fetch the cart items along with seller_id
    $sql = mysqli_query($conn, "SELECT cart.*, products.seller_id 
            FROM cart 
            INNER JOIN products ON cart.image = products.image_01 
            WHERE cart.buyer_id = '$buyer_id'");
   

    $price_total = 0;
    $total_product = '';
    $seller_ids = array(); // Array to store seller_ids
    $order_details = array(); // Array to store order details for each product

    if(mysqli_num_rows($sql) > 0){
        while($product_item = mysqli_fetch_assoc($sql)){
            // Calculate total price for each item
            $product_price = number_format($product_item['price'] * $product_item['quantity']);
            $price_product_numeric = str_replace(',', '', $product_price);
            $price_total += $price_product_numeric;

            // Append product details to $total_product string
            $total_product .= $product_item['image'] .' ('. $product_item['quantity'] .') ';

            // Store seller_id and image for each product
            $order_details[] = array(
                'seller_id' => $product_item['seller_id'],
                'image' => $product_item['image'],
                'quantity' => $product_item['quantity'],
                'price' => $product_item['price'] // Assuming you also want to store the price
            );

            // Store seller_id in the array
            $seller_ids[] = $product_item['seller_id'];
        }
    }

    // Insert order details into the order table
    $detail_query = mysqli_query($conn, "INSERT INTO `order` (order_id, name, number, email, method, flat, street, city, state, country, pin_code, total_products, total_price) VALUES ('$buyer_id', '$name', '$number', '$email', '$method', '$flat', '$street', '$city', '$state', '$country', '$pin_code', '$total_product', '$price_total')") or die('query failed');

    // If the order details were successfully inserted, associate seller IDs with the order
    if($detail_query){
        // Get the ID of the newly inserted order
        $order_id = mysqli_insert_id($conn);

        // Insert seller IDs into the order_seller table
        foreach ($order_details as $order_item) {
            $seller_id = $order_item['seller_id'];
            $image = $order_item['image'];
            $quantity = $order_item['quantity'];
            $price = $order_item['price'];
            $total_price = $quantity * $price ;

            $order_seller_query = mysqli_query($conn, "INSERT INTO order_seller (order_id, seller_id, image, quantity, total_price, payment_status) VALUES ('$buyer_id', '$seller_id', '$image', '$quantity', '$total_price', 'pending')");
            if (!$order_seller_query) {
                die('Failed to insert order seller relationship');
            }
        }

// After processing the form submission
$payment_method = $_POST['method'];

if ($payment_method === "cash_on_delivery") {
    // Process Cash on Delivery
    echo "
        <div class='order-message-container'>
        <div class='message-container'>
            <h3>Thank you for shopping!</h3>
            <div class='order-detail'>
                <span>".$total_product."</span>
                <span class='total'>Total : ".$price_total."/-</span>
            </div>
            <div class='customer-details'>
                <p>Your name: <span>".$name."</span></p>
                <p>Your number: <span>".$number."</span></p>
                <p>Your email: <span>".$email."</span></p>
                <p>Your address: <span>".$flat.", ".$street.", ".$city.", ".$state.", ".$country." - ".$pin_code."</span></p>
                <p>(*Your order has been placed*)</p>
            </div>
            <a href='index_buyer.php' class='btn'>GO BACK</a>
        </div>
        </div>";
} elseif ($payment_method === "credit_card") {
   echo "
   <div class='order-message-container'>
   <div class='message-container'>
       <h3>Thank you for shopping!</h3>
       <div class='order-detail'>
           <span>".$total_product."</span>
           <span class='total'>Total : ".$price_total."/-</span>
       </div>
       <div class='customer-details'>
           <p>Your name: <span>".$name."</span></p>
           <p>Your number: <span>".$number."</span></p>
           <p>Your email: <span>".$email."</span></p>
           <p>Your address: <span>".$flat.", ".$street.", ".$city.", ".$state.", ".$country." - ".$pin_code."</span></p>
           <p>(*Your order has been placed*)</p>
       </div>
       <a href='credit_payment.html' class='btn'>Payment<a>
       <a href='index_buyer.php' class='btn'>GO BACK</a>
   </div>
   </div>";
    
} 
    
} else {
    // Invalid Payment Method
    echo "Invalid payment method selected.";
}
// Clear the shopping cart
$delete_cart_query = mysqli_query($conn, "DELETE FROM cart WHERE buyer_id = '$buyer_id'");
if (!$delete_cart_query) {
    die('Failed to clear shopping cart');
}

        
    }


?>






<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>checkout</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style1.css">

</head>
<body>

<?php include 'header2.php'; ?>

<div class="container">

<section class="checkout-form">

   <h1 class="heading">Complete Your Order</h1>

   <form action="" method="post">

   <div class="display-order">
   <?php
        $sql = mysqli_query($conn,"SELECT cart.*, products.seller_id
        FROM cart
        INNER JOIN products ON cart.image = products.image_01
        WHERE cart.buyer_id = '$buyer_id'");



// Initialize total and grand total variables
$total = 0;
$grand_total = 0;


         
         if(mysqli_num_rows($sql) > 0){
            while($fetch_cart = mysqli_fetch_assoc($sql)){
            $total_price = number_format($fetch_cart['price'] * $fetch_cart['quantity']);
            $total_price_numeric = str_replace(',', '', $total_price); // Remove commas from $sub_total
            $grand_total = $total += $total_price_numeric;
   
       echo "<span>" . $fetch_cart['image'] . " (" . $fetch_cart['quantity'] . ")</span>";

// Retrieve and display seller_id for the ordered item
echo "<span>Seller ID: " . $fetch_cart['seller_id'] . "</span>";

     
   
         }
      }else{
         echo "<div class='display-order'><span>your cart is empty!</span></div>";
      }
      echo "<span class='grand-total'>Total Amount : $grand_total/-</span>";
      ?>
     
   
   </div>

      <div class="flex">
         <div class="inputBox">
            <span>your name</span>
            <input type="text" placeholder="enter your name" name="name" required>
         </div>
         <div class="inputBox">
            <span>your number</span>
            <input type="number" placeholder="enter your number" name="number" required>
         </div>
         <div class="inputBox">
            <span>your email</span>
            <input type="email" placeholder="enter your email" name="email" required>
         </div>
         <div class="inputBox">
            <span>payment method</span>
            <select name="method">
               <option selected>Select your payment method </option>
               <option value="cash_on_delivery" >cash on devlivery</option>
               <option value="credit_card" >credit card</option>
            </select>
         </div>
         <div class="inputBox">
            <span>address line 1</span>
            <input type="text" placeholder="e.g. flat no." name="flat" required>
         </div>
         <div class="inputBox">
            <span>address line 2</span>
            <input type="text" placeholder="e.g. street name" name="street" required>
         </div>
         <div class="inputBox">
            <span>city</span>
            <input type="text" placeholder="e.g. mumbai" name="city" required>
         </div>
         <div class="inputBox">
            <span>state</span>
            <input type="text" placeholder="e.g. maharashtra" name="state" required>
         </div>
         <div class="inputBox">
            <span>country</span>
            <input type="text" placeholder="e.g. india" name="country" required>
         </div>
         <div class="inputBox">
            <span>pin code</span>
            <input type="text" placeholder="e.g. 123456" name="pin_code" required>
         </div>
      </div>
      <input type="submit" value="Place Order" name="order_btn" class="btn">
   </form>

</section>

</div>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>