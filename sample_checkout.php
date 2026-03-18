$buyer_id = $_SESSION["user_id"];
         $sql = "SELECT * FROM cart WHERE buyer_id = '$buyer_id'";
         $select_cart = $conn->query($sql);
         $total = 0;
         $grand_total = 0;




 <span><?= $fetch_cart['image']; ?>(<?= $fetch_cart['quantity']; ?>)</span>



?php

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

   $sql = "SELECT * FROM cart WHERE buyer_id = '$buyer_id'";
   $cart_query = $conn->query($sql);
   $price_total = 0;
   if(mysqli_num_rows($cart_query) > 0){
      while($product_item = mysqli_fetch_assoc($cart_query)){
         $product_name[] = $product_item['image'] .' ('. $product_item['quantity'] .') ';
         $product_price = number_format($product_item['price'] * $product_item['quantity']);
         $price_product_numeric = str_replace(',', '', $product_price); // Remove commas from $sub_tota
         $price_total += $price_product_numeric;
      };
   };
   $total_product = implode(', ',$product_name);
   $detail_query = mysqli_query($conn, "INSERT INTO `order`(order_id,name, number, email, method, flat, street, city, state, country, pin_code, total_products, total_price) VALUES('$buyer_id','$name','$number','$email','$method','$flat','$street','$city','$state','$country','$pin_code','$total_product','$price_total')") or die('query failed');

   if($cart_query && $detail_query){
      echo "
      <div class='order-message-container'>
      <div class='message-container'>
         <h3>thank you for shopping!</h3>
         <div class='order-detail'>
            <span>".$total_product."</span>
            <span class='total'> total : ".$price_total."/-  </span>
         </div>
         <div class='customer-details'>
            <p> your name : <span>".$name."</span> </p>
            <p> your number : <span>".$number."</span> </p>
            <p> your email : <span>".$email."</span> </p>
            <p> your address : <span> ".$flat.", ".$street.", ".$city.", ".$state.", ".$country." - ".$pin_code."</span> </p>
            <p>(*Your Order Is Placed*)</p>
         </div>
            <a href='index_buyer.php' class='btn'>GO BACK</a>
         </div>
      </div>
      ";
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
        $sql = "SELECT cart.*, products.seller_id
        FROM cart
        INNER JOIN products ON cart.image = products.image
        WHERE cart.buyer_id = '$buyer_id'";

// Execute the query
$select_cart = $conn->query($sql);

// Initialize total and grand total variables
$total = 0;
$grand_total = 0;


         
         if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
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
               <option value="cash on delivery" selected>cash on devlivery</option>
               <option value="credit cart">credit cart</option>
               <option value="paypal">paypal</option>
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
      <input type="submit" value="Order Now" name="order_btn" class="btn">
   </form>

</section>

</div>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>