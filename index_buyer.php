<?php
// Include the database connection
@include 'config.php';
session_start();

if(isset($_POST['add_to_cart'])){
   $buyer_id = $_SESSION["user_id"];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE buyer_id = '$buyer_id'");
   if(mysqli_num_rows($select_cart) < 0){
      $message[] = 'product already added to cart';
   }
   else{
      $insert_product = mysqli_query($conn, "INSERT INTO `cart`(buyer_id, price, image, quantity) VALUES('$buyer_id', '$product_price', '$product_image', '$product_quantity')");
      $message[] = 'product added to cart successfully';
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Marketplace</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="product.css">
    <style>
      #profile{
   height: 200px;
   width: 200px;
   border-radius: 50%;
   margin: 20px 0px;
}
#title{
   margin:0px 0px;
   font-size: 20px;
}
.products{
   display: flex;
   flex-direction: row;
   justify-content: space-evenly;
}

#profile2{
   height: 200px;
   width: 200px;
   border-radius: 50%;
   margin: 20px 30px;
}
</style>
</head>
<body>
    <?php

    if(isset($message)){
       foreach($message as $message){
          echo '<div class="message"><span>'.$message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
       };
    };

    ?>
    <?php include 'header2.php'; ?>

    <div class="container">  
      <h1 class="heading">SALES CATEGORIES</h1>

        <section class="products">
          
            <div class="one">
            <a href="silk.php"><img src="uploaded_img/image12.jpg" id="profile"></a>
            <p id="title">SILK SAREE COLLECTION</p>
            </div>
            <div class="two">
            <a href="cotton.php"><img src="uploaded_img/image13.jpg" id="profile2"></a>
            <p id="title">COTTON SAREE COLLECTION </p>
            </div>
            <div class="three">
            <a href="dhoti.php"><img src="uploaded_img/pic7.jpg" id="profile"></a>
            <p id="title">DHOTI COLLECTION</p>
            </div>
            <div>
            <a href="towel.php"><img src="uploaded_img/tow5.jpg" id="profile"></a>
            <p id="title">TOWEL COLLECTION</p>
            </div>
   
       </section> 
   </div>
   </body>
   <html>
            