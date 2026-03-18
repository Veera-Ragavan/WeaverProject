<?php

include 'config.php';

session_start();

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
   <title>quick view</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style1.css">
   <link rel="stylesheet" href="product.css">
<style>
 .quick-view form{
   padding:2rem;
   border-radius: .5rem;
   border:var(--border);
   background-color: var(--white);
   box-shadow: var(--box-shadow);
   margin-top: 1rem;
}

.quick-view form .row{
   display: flex;
   align-items: center;
   gap:1.5rem;
   flex-wrap: wrap;
}

.quick-view form .row .image-container{
   margin-bottom: 2rem;
   flex:1 1 40rem;
}

.quick-view form .row .image-container .main-image img{
   height: 30rem;
   width: 100%;
   object-fit: contain;
}

.quick-view form .row .image-container .sub-image{
   display: flex;
   gap:1.5rem;
   justify-content: center;
   margin-top: 2rem;
}

.quick-view form .row .image-container .sub-image img{
   height: 7rem;
   width: 10rem;
   object-fit: contain;
   padding:.5rem;
   border:var(--border);
   cursor: pointer;
   transition: .2s linear;
}

.quick-view form .row .image-container .sub-image img:hover{
   transform: scale(1.1);
}

.quick-view form img{
   width: 100%;
   height: 20rem;
   object-fit: contain;
   margin-bottom: 2rem;
}

.quick-view form .row .content{
   flex:1 1 40rem;
}

.quick-view form .row .content .name{
   font-size: 2rem;
   color:var(--black);
}

.quick-view form .row .flex{
   display: flex;
   align-items: center;
   justify-content: space-between;
   gap:1rem;
   margin:1rem 0;
}

.quick-view form .row .flex .qty{
   width: 7rem;
   padding:1rem;
   border:var(--border);
   font-size: 1.8rem;
   color:var(--black);
   border-radius: .5rem;
}

.quick-view form .row .flex .price{
   font-size: 2rem;
   color:var(--red);
}

.quick-view form .row .content .details{
   font-size: 1.6rem;
   color:var(--light-color);
   line-height: 2;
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
<section class="quick-view">

   <h1 class="heading">quick view</h1>

   <?php
     $seller_id = $_GET['pid'];
     // Retrieve products from the database
     $select_products = mysqli_query($conn, "SELECT id,name,price,image_01,image_02,image_03,description FROM products WHERE id = '$seller_id'");
     if(mysqli_num_rows($select_products) > 0){
        while($fetch_product = mysqli_fetch_assoc($select_products)){
   ?>
   <form action="" method="post" class="box">
      <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
      <div class="row">
         <div class="image-container">
            <div class="main-image">
               <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
        </div>
        <div class="sub-image">
               <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
               <img src="uploaded_img/<?= $fetch_product['image_02']; ?>" alt="">
               <img src="uploaded_img/<?= $fetch_product['image_03']; ?>" alt="">
            </div>
         </div>
         <div class="content">
            <div class="name"><?= $fetch_product['name']; ?></div>
            <div class="flex">
               <div class="price"><span>Rs:</span><?= $fetch_product['price']; ?><span>/-</span></div>
               <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
            </div>
            <div class="details">Details :<?= $fetch_product['description']; ?></div>
            <div class="flex-btn">
               <input type="submit" value="add to cart" class="btn" name="add_to_cart">
              <!-- Inside your loop where you display the products -->

    <input type="hidden" name="buy_now_image" value="<?php echo $fetch_cart['image_01']; ?>">
    <input type="hidden" name="buy_now_price" value="<?php echo $fetch_cart['price']; ?>">
    <a href="checkout1.php?pid=<?= $fetch_product['id']; ?>" class="btn" >Buy Now</a>


            </div>
         </div>
      </div>
   </form>
   <?php
      }
   }else{
      echo '<p class="empty">no products added yet!</p>';
   }
   ?>

</section>
<script >
   document.addEventListener('DOMContentLoaded', function() {
    // Select the main image and all sub-images
    let mainImage = document.querySelector('.quick-view .box .row .image-container .main-image img');
    let subImages = document.querySelectorAll('.quick-view .box .row .image-container .sub-image img');

    // Loop through each sub-image and attach a click event listener
    subImages.forEach(subImage => {
        subImage.addEventListener('click', function() {
            // When a sub-image is clicked, set its source as the source of the main image
            mainImage.src = subImage.src;
        });
    });
});

</script>

</body>
</html>