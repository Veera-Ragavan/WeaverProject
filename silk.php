<?php
// Include the database connection
@include 'config.php';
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
      
      $insert_product = mysqli_query($conn, "INSERT INTO `cart`(buyer_id, pid, name, price, image, quantity) VALUES('$buyer_id','$pid','$name', '$product_price', '$product_image', '$qty')");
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
   <title>Silk Collections</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style1.css">
   <link rel="stylesheet" href="product.css">
   
   <style>
   p{
   font-size: 20px;
   color: black;
   margin: 0px 20px;
}
.star {
    font-size: 24px;
    color: #ccc;
    cursor: pointer;
}

.star.active {
    color: orange; /* Color for filled stars */
}
.box{
   height: 450px;
}
.btn{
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
   left: 10px;
   
}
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
   
<?php

if(isset($message)){
   foreach($message as $message){
      echo '<div class="message"><span>'.$message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
   };
};

?>

<?php include 'header2.php'; ?>

<div class="container">
    <section class="products">
        <h1 class="heading">SILK SAREE COLLECTIONS</h1>
        <div class="box-container">
            <?php
            $seller_id = $_SESSION['user_id'];
            // Retrieve products from the database
            $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'silk_saree'");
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
      <?php

      // Include your database connection file
      @include 'config.php';
      
      // Retrieve the image filename from the query string or any other method you use to identify the image
      $image_filename = $fetch_product['image_01'];
      
      // Fetch all ratings for the specified image from the database
      $select_ratings = mysqli_query($conn, "SELECT rating FROM rating WHERE image='$image_filename'");
      
      $total_ratings = 0; // Initialize total ratings
      $num_ratings = mysqli_num_rows($select_ratings); // Get the total number of ratings
      
      // Loop through each rating and sum them up
      while($row = mysqli_fetch_assoc($select_ratings)) {
          $total_ratings += $row['rating'];
      }
      
      // Calculate the average rating
      if ($num_ratings > 0) {
          $average_rating = $total_ratings / $num_ratings;
      } else {
          $average_rating = 0; // Set average rating to 0 if there are no ratings
      }
      
      // Close the database connection
      $conn->close();
      
      // Convert the average rating to a star rating format
      $filled_stars = round($average_rating * 2) / 2; // Round to the nearest half-star
      
      // Display the star rating
      echo '<div class="star-rating">';
      for ($i = 1; $i <= 5; $i++) {
          if ($i <= $filled_stars) {
              // Filled star
              echo '<span class="star active">&#9733;</span>';
          } else {
              // Empty star
              echo '<span class="star">&#9733;</span>';
          }
      }
      echo '</div>';
      ?>
      <div class="flex">
         <div class="price"><span>RS </span><?= $fetch_product['price']; ?><span>/-</span></div>
         <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
      </div>
      <div  class="average-rating">
      
      
</div>
      <input type="submit" value="add to cart" class="btn" name="add_to_cart">
      <a href="checkout1.php?pid=<?= $fetch_product['id']; ?>" class="buy" >Buy Now</a>
   </form>
   <?php
      }
   }else{
      echo '<p class="empty">no products found!</p>';
   }
   ?>

   </div>

</section>













</div>

<!-- custom js file link  -->
<script src="js/script.js"></script>
</body>
</html>










