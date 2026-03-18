<?php

include 'config.php';
session_start();

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    $delete_query = mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id ") or die('query failed');
    if($delete_query){
       header('location:view_products.php');
       $message[] = 'product has been deleted';
    }else{
       header('location:view_products.php');
       $message[] = 'product could not be deleted';
    };
 };
 
 if(isset($_POST['update'])){

   $pid = $_POST['pid'];
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $details = $_POST['details'];
   $details = filter_var($details, FILTER_SANITIZE_STRING);

   $update_product = mysqli_query($conn, "UPDATE `products` SET name = '$name', price = '$price', description = '$details' WHERE id = '$pid'");


   $message[] = 'product updated successfully!';

   $old_image_01 = $_POST['old_image_01'];
   $image_01 = $_FILES['image_01']['name'];
   $image_01 = filter_var($image_01, FILTER_SANITIZE_STRING);
   $image_size_01 = $_FILES['image_01']['size'];
   $image_tmp_name_01 = $_FILES['image_01']['tmp_name'];
   $image_folder_01 = 'uploaded_img/'.$image_01;

   if(!empty($image_01)){
      if($image_size_01 > 200000000){
         $message[] = 'image size is too large!';
      }else{
         $update_image_01 = mysqli_query($conn,"UPDATE `products` SET image_01 ='$image_01' WHERE id = '$pid'");
         move_uploaded_file($image_tmp_name_01, $image_folder_01);
        
      }
   }

   $old_image_02 = $_POST['old_image_02'];
   $image_02 = $_FILES['image_02']['name'];
   $image_02 = filter_var($image_02, FILTER_SANITIZE_STRING);
   $image_size_02 = $_FILES['image_02']['size'];
   $image_tmp_name_02 = $_FILES['image_02']['tmp_name'];
   $image_folder_02 = 'uploaded_img/'.$image_02;

   if(!empty($image_02)){
      if($image_size_02 > 200000000){
         $message[] = 'image size is too large!';
      }else{
         $update_image_02 = mysqli_query($conn, "UPDATE `products` SET image_02 = '$image_02' WHERE id = '$pid'");
         move_uploaded_file($image_tmp_name_02, $image_folder_02);
         
      }
   }

   $old_image_03 = $_POST['old_image_03'];
   $image_03 = $_FILES['image_03']['name'];
   $image_03 = filter_var($image_03, FILTER_SANITIZE_STRING);
   $image_size_03 = $_FILES['image_03']['size'];
   $image_tmp_name_03 = $_FILES['image_03']['tmp_name'];
   $image_folder_03 = 'uploaded_img/'.$image_03;

   if(!empty($image_03)){
      if($image_size_03 > 200000000){
         $message[] = 'image size is too large!';
      }else{
         $update_image_03 = mysqli_query($conn, "UPDATE `products` SET image_03 = '$image_03' WHERE id = '$pid'");
         move_uploaded_file($image_tmp_name_03, $image_folder_03);
         
         
      }
   }

}
?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
    <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- custom css file link  -->
<link rel="stylesheet" href="style1.css">
<style>
   .edit-form-container{
   position: fixed;
   top:0; left:0;
   z-index: 1100;
   padding:2rem;
   display: none;
   align-items: center;
   justify-content: center;
   min-height: 100vh;
   width: 100%;
}
.edit-form-container form{
   background-color: var(--white);
   border-radius: .5rem;
   border:var(--border);
   padding:2rem;
   max-width: 50rem;
   margin:0 auto;
}
   .edit-form-container form .image-container{
   margin-bottom: 2rem;
}

.edit-form-container form .image-container .main-image img{
   height: 20rem;
   width: 100%;
   object-fit: contain;
}

.edit-form-container form .image-container .sub-image{
   display: flex;
   gap:1rem;
   justify-content: center;
   margin:1rem 0;
}

.edit-form-container form .image-container .sub-image img{
   height: 5rem;
   width: 7rem;
   object-fit: contain;
   padding:.5rem;
   border:var(--border);
   cursor: pointer;
   transition: .2s linear;
}
.edit-form-container form .image-container .sub-image img:hover{
   transform: scale(1.1);
}

.edit-form-container form .box{
   width: 100%;
   border-radius: .5rem;
   padding:1.4rem;
   font-size: 1.8rem;
   color:var(--black);
   background-color: var(--light-bg);
   margin:1rem 0;
   border: 1px solid gray;

}

.edit-form-container form span{
   font-size: 1.7rem;
   color:var(--light-color);
}

.edit-form-container form textarea{
   height: 15rem;
   resize: none;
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
<?php include 'header1.php'; ?>

<div class="container">

    
<section class="display-product-table">

<table>

      <thead>
         <th>Product image</th>
         <th>Product Price</th>
         <th>Product Type</th>
         <th>Category</th>
         <th>Description</th>
         <th>action</th>
      </thead>

      <tbody>

<?php
$seller_id = $_SESSION["user_id"];
$sql = "SELECT * FROM products WHERE seller_id = '$seller_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><img src="uploaded_img/<?php echo $row['image_01']; ?>" height="100" alt=""></td>
            <td>Rs<?php echo $row['price']; ?>/-</td>
            <td><?php echo $row['product_type']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td>
               <a href="view_products.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this product?');"> <i class="fas fa-trash"></i> Delete </a>
               <a href="view_products.php?edit=<?php echo $row['id']; ?>" class="option-btn"> <i class="fas fa-edit"></i> Update </a>
            </td>
        </tr>

        <?php
        };    
      }
      else {
    echo "<tr><td colspan='6'>No product added</td></tr>";
   };
   ?>
 </tbody>
   </table>  


</section>

<section class="edit-form-container">

   <?php
   if(isset($_GET['edit'])){
      $edit_id = $_GET['edit'];
      $sql = "SELECT * FROM products WHERE id = '$edit_id'";
      $result = $conn->query($sql);
      $conn->close();
      if ($result->num_rows > 0) {
         while ($fetch_edit = $result->fetch_assoc()) {
   ?>

   <form action="" method="post" enctype="multipart/form-data">
   <input type="hidden" name="pid" value="<?= $fetch_edit['id']; ?>">
      <input type="hidden" name="old_image_01" value="<?= $fetch_edit['image_01']; ?>">
      <input type="hidden" name="old_image_02" value="<?= $fetch_edit['image_02']; ?>">
      <input type="hidden" name="old_image_03" value="<?= $fetch_edit['image_03']; ?>">
      <div class="image-container">
         <div class="main-image">
            <img src="uploaded_img/<?= $fetch_edit['image_01']; ?>" alt="">
         </div>
         <div class="sub-image">
            <img src="uploaded_img/<?= $fetch_edit['image_01']; ?>" alt="">
            <img src="uploaded_img/<?= $fetch_edit['image_02']; ?>" alt="">
            <img src="uploaded_img/<?= $fetch_edit['image_03']; ?>" alt="">
         </div>
      </div>
      <span>update name</span>
      <input type="text" name="name" required class="box" maxlength="100" placeholder="enter product name" value="<?= $fetch_edit['name']; ?>">
      <span>update price</span>
      <input type="number" min="0" class="box" required name="price" value="<?php echo $fetch_edit['price']; ?>">
      <span>update details</span>
      <textarea name="details" class="box" required placeholder="Description"><?php echo $fetch_edit['description']; ?></textarea>
      <span>update image 01</span>
      <input type="file" class="box"  name="image_01" accept="image/png, image/jpg, image/jpeg" >
      <span>update image 02</span>
      <input type="file" class="box"  name="image_02" accept="image/png, image/jpg, image/jpeg" >
      <span>update image 03</span>
      <input type="file" class="box"  name="image_03" accept="image/png, image/jpg, image/jpeg" >
      <input type="submit" value="Update" name="update" class="btn">
      <a href="post_product.php" class="option-btn">Go Back</a>
   </form>

   <?php
         };
      };
      echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
   };
   ?>

</section>
</div>

<script >
   document.addEventListener('DOMContentLoaded', function() {
    // Select the main image and all sub-images
    let mainImage = document.querySelector('.edit-form-container .image-container .main-image img');
    let subImages = document.querySelectorAll('.edit-form-container .image-container .sub-image img');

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
