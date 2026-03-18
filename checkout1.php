<?php
include 'config.php';
session_start();

if(isset($_POST['buy_now_btn'])){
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
    
    // Fetch details of the clicked item
    if(isset($_GET['pid'])){
        $pid = $_GET['pid'];
        // Assuming you have already established a database connection $conn
        $product_details_query = mysqli_query($conn, "SELECT seller_id, price,image_01 FROM products WHERE id = '$pid'");
        
        if ($product_details_query) {
            if(mysqli_num_rows($product_details_query) > 0){
                $product_details = mysqli_fetch_assoc($product_details_query);
                $seller_id = $product_details['seller_id'];
                $product_price = $product_details['price'];
                $product_image =$product_details['image_01'];
                
                // Calculate total price
                $quantity = 1; // Assuming quantity is always 1 for buy now
                $total_price = $product_price * $quantity;
                
                // Insert order details
                $insert_order_query = mysqli_query($conn, "INSERT INTO `order` (order_id, name, number, email, method, flat, street, city, state, country, pin_code, total_products, total_price) VALUES ('$buyer_id', '$name', '$number', '$email', '$method', '$flat', '$street', '$city', '$state', '$country', '$pin_code', 1, '$total_price')");
                
                if ($insert_order_query) {
                    // Get the ID of the newly inserted order
                    $order_id = mysqli_insert_id($conn);
                    
                    // Insert seller ID into the order_seller table
                    $insert_order_seller_query = mysqli_query($conn, "INSERT INTO order_seller (order_id, seller_id, quantity, total_price, payment_status) VALUES ('$order_id', '$seller_id', 1, '$total_price', 'pending')");
                    
                    if ($insert_order_seller_query) {
                        // Proceed with displaying order message and clearing the shopping cart
                        $payment_method = $_POST['method'];
                        if ($payment_method === "cash_on_delivery") {

                        echo "<div class='order-message-container'>";
                        echo "<div class='message-container'>";
                        echo "<h3>Thank you for shopping!</h3>";
                        echo "<div class='order-detail'>";
                        echo "<span>". $product_image ."</span>";
                        echo "<span class='total'>Total : " . $total_price . "/-</span>";
                        echo "</div>";
                        echo "<div class='customer-details'>";
                        echo "<p>Your name: <span>" . $name . "</span></p>";
                        echo "<p>Your number: <span>" . $number . "</span></p>";
                        echo "<p>Your email: <span>" . $email . "</span></p>";
                        echo "<p>Your address: <span>" . $flat . ", " . $street . ", " . $city . ", " . $state . ", " . $country . " - " . $pin_code . "</span></p>";
                        echo "<p>(*Your order has been placed*)</p>";
                        echo "</div>";
                        echo "<a href='index_buyer.php' class='btn'>GO BACK</a>";
                        echo "</div>";
                        echo "</div>";
                        
                        // Clear the shopping cart
                    } 
                    elseif ($payment_method === "credit_card")
                    {
                     echo "<div class='order-message-container'>";
                        echo "<div class='message-container'>";
                        echo "<h3>Thank you for shopping!</h3>";
                        echo "<div class='order-detail'>";
                        echo "<span>". $product_image ."</span>";
                        echo "<span class='total'>Total : " . $total_price . "/-</span>";
                        echo "</div>";
                        echo "<div class='customer-details'>";
                        echo "<p>Your name: <span>" . $name . "</span></p>";
                        echo "<p>Your number: <span>" . $number . "</span></p>";
                        echo "<p>Your email: <span>" . $email . "</span></p>";
                        echo "<p>Your address: <span>" . $flat . ", " . $street . ", " . $city . ", " . $state . ", " . $country . " - " . $pin_code . "</span></p>";
                        echo "<p>(*Your order has been placed*)</p>";
                        echo "</div>";
                        echo "<a href='credit_payment.html' class='btn'>Payment<a>";
                        echo "<a href='index_buyer.php' class='btn'>GO BACK</a>";
                        echo "</div>";
                        echo "</div>";
                        
                    }
                  }
                  else {
                        echo "Failed to insert order seller relationship.";
                    }
                } else {
                    echo "Failed to insert order details.";
                }
            } else {
                echo "<div class='display-order'><span>No product found!</span></div>";
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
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
if(isset($_GET['pid'])){
    $pid = $_GET['pid'];
    // Assuming you have already established a database connection $conn
    $product_details_query = mysqli_query($conn, "SELECT seller_id, image_01, price FROM products WHERE id = '$pid'");
    
    if ($product_details_query) {
      if(mysqli_num_rows($product_details_query) > 0){
        $product_details = mysqli_fetch_assoc($product_details_query);
        $seller_id = $product_details['seller_id'];
        $image = $product_details['image_01'];
        $quantity = 1;
        $product_price = $product_details['price'];
        
        // Assuming you have already retrieved $qty from the form
      
        // Calculate total price
        $total_price = $product_price * $quantity;
        
        echo "<div class='display-order'>";
        echo "<span>Product: " . $image . " (" . $quantity . ")</span>";
        echo "<span>Seller ID: " . $seller_id . "</span>";
        echo "<span>Total Amount : $total_price /-</span>";
        echo "</div>";
    } else {
        echo "<div class='display-order'><span>No product found!</span></div>";
    }
} else {
   // Display error message
   echo "Error: " . mysqli_error($conn);
}
}
else {
    echo "<div class='display-order'><span>No product ID specified!</span></div>";
}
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
      <input type="submit" value="Place Order" name="buy_now_btn" class="btn">
   </form>

</section>

</div>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>