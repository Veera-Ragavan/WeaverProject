<?php

include 'config.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};
if(isset($_POST['add_to_cart'])){
   $buyer_id = $_SESSION["user_id"];
   $name =$_POST['name'];
   $product_price = $_POST['price'];
   $product_image = $_POST['image'];
   $pid= $_POST['pid'];
   $name = $_POST['name'];
   $qty =$_POST['qty'];

   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE image = '$product_image' AND buyer_id='$buyer_id'");
   if(mysqli_num_rows($select_cart) > 0){
      $message[] = 'product already added to cart';
   }
   else{

         $select_wish = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name ='$product_image' AND buyer_id ='$buyer_id'");

         if(mysqli_num_rows($select_wish) > 0){
            $delete_wishlist = mysqli_query($conn, "DELETE FROM `wishlist` WHERE name ='$product_image' AND buyer_id = '$buyer_id'");
         }
         $insert_product = mysqli_query($conn, "INSERT INTO `cart`(buyer_id, pid, name, price, image,quantity) VALUES('$buyer_id','$pid', '$name', '$product_price', '$product_image', '$qty')");
         $message[] = 'product added to cart successfully';
   }
   
}

if(isset($_POST['add_to_wishlist'])){
   $buyer_id = $_SESSION["user_id"];
   $name =$_POST['name'];
   $product_price = $_POST['price'];
   $product_image = $_POST['image'];
   $pid= $_POST['pid'];
   $name = $_POST['name'];
   $qty =$_POST['qty'];

   $select_wish = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE image = '$product_image' AND buyer_id ='$buyer_id'");
   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE image = '$product_image' AND buyer_id ='$buyer_id'");
   if(mysqli_num_rows($select_wish) > 0){
      $message[] = 'product already added to wishlist';
   }
   
   elseif(mysqli_num_rows($select_cart) > 0)
   {
      $message[] = 'product already add to cart';
   }
   else{
      
      $insert_product = mysqli_query($conn, "INSERT INTO `wishlist`(buyer_id, pid, name, price, image,quantity) VALUES('$buyer_id','$pid', '$name', '$product_price', '$product_image', '$qty')");
      $message[] = 'product added to wishlist successfully';
   }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>search page</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style1.css">
   <link rel="stylesheet" href="product.css">
<style>
   .buy{
   display: block;
   width: 45%;
   margin-top: 1rem;
   border-radius: .5rem;
   padding:1rem;
   font-size: 1.7rem;
   text-transform: capitalize;
   color:var(--white);
   cursor: pointer;
   text-align: center;
   position: relative;
   left: 150px;
   bottom: 53px;
   border: 1px solid --red;
   background-color: var(--red);
}
</style>
</head>
<body>
   
<?php include 'header2.php'; ?>

<section class="search-form">
   <form action="" method="post">
      <input type="text" name="search_box" placeholder="search here..." maxlength="100" class="box" required>
      <button type="submit" class="fas fa-search" name="search_btn"></button>
   </form>
</section>

<section class="products" style="padding-top: 0; min-height:100vh;">

   <div class="box-container">

   <?php
     if(isset($_POST['search_box']) OR isset($_POST['search_btn'])){
     $search_box = $_POST['search_box'];
     $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE name LIKE '%{$search_box}%'"); 
     if(mysqli_num_rows($select_products) > 0){
      while($fetch_product = mysqli_fetch_assoc($select_products)){
   ?>
   <form action="" method="post" class="box">
      <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
      <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>
      <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
      <div class="name"><?= $fetch_product['name']; ?></div>
      <div class="flex">
         <div class="price"><span>$</span><?= $fetch_product['price']; ?><span>/-</span></div>
         <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
      </div>
      <input type="submit" value="add to cart" class="btn" name="add_to_cart">
      <a href="checkout1.php?pid=<?= $fetch_product['id']; ?>" class="buy" >Buy Now</a>
   </form>
   <?php
         }
      }else{
         echo '<p class="empty">no products found!</p>';
      }
   }
   ?>

   </div>

</section>














<script src="js/script.js"></script>

</body>
</html>