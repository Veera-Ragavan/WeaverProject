<?php
// Include the database connection
include 'config.php';
session_start();

if(isset($_POST['add_product'])){
    $seller_id = $_SESSION["user_id"];
    $p_name = $_POST["p_name"];
    $p_type = $_POST['product_type'];
    $p_category = $_POST['category']; // Added category field
    $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $details = $_POST['details'];
   $details = filter_var($details, FILTER_SANITIZE_STRING);

   $image_01 = $_FILES['image_01']['name'];
   $image_01 = filter_var($image_01, FILTER_SANITIZE_STRING);
   $image_size_01 = $_FILES['image_01']['size'];
   $image_tmp_name_01 = $_FILES['image_01']['tmp_name'];
   $image_folder_01 = 'uploaded_img/'.$image_01;

   $image_02 = $_FILES['image_02']['name'];
   $image_02 = filter_var($image_02, FILTER_SANITIZE_STRING);
   $image_size_02 = $_FILES['image_02']['size'];
   $image_tmp_name_02 = $_FILES['image_02']['tmp_name'];
   $image_folder_02 = 'uploaded_img/'.$image_02;

   $image_03 = $_FILES['image_03']['name'];
   $image_03 = filter_var($image_03, FILTER_SANITIZE_STRING);
   $image_size_03 = $_FILES['image_03']['size'];
   $image_tmp_name_03 = $_FILES['image_03']['tmp_name'];
   $image_folder_03 = 'uploaded_img/'.$image_03;

    // Determine the page where the product will be stored based on category
    $page = '';
    if ($p_category == 'silk') {
        $page = 'silk.php';
    } elseif ($p_category == 'cotton') {
        $page = 'cotton.php';
    } elseif ($p_category == 'dhoti') {
        $page = 'dhoti.php';
    } else {
        $page = 'towel.php';
    }

    // Insert the product into the database
    $insert_query = mysqli_query($conn, "INSERT INTO `products`(seller_id,name, product_type, category, price, description, image_01, image_02, image_03) VALUES ('$seller_id','$p_name', '$p_type', '$p_category', '$price', '$details', '$image_01', '$image_02', '$image_03')");

        // Move uploaded image to the designated folder
        if($insert_query){
            if($image_size_01 > 2000000 OR $image_size_02 > 2000000 OR $image_size_03 > 2000000){
               $message[] = 'image size is too large!';
            }else{
               move_uploaded_file($image_tmp_name_01, $image_folder_01);
               move_uploaded_file($image_tmp_name_02, $image_folder_02);
               move_uploaded_file($image_tmp_name_03, $image_folder_03);
               $message[] = 'new product added!';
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
   <title>seller panel</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style1.css">
   <style>
    span{
        font-size:15px;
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

<section class="add products">

<form action="" method="post" class="add-product-form" enctype="multipart/form-data">
   <h3>Add a New Product</h3>
    <div class="inputBox">
    <span>product name (required)</span>
   <input type="text" name="p_name" placeholder="enter the product name"  class="box" required>
</div>
<span>Product Type</span>
   <select name="product_type" id="product_type" class="box" required>
       <option value="">Select Product Type</option>
       <option value="clothing">Cloth</option>
       <option value="machinery">Machinery</option>
   </select>
   <div id="category_div" style="display:none;">
       <select name="category" id="category" class="box">
           <option value="cotton_saree">Cotton Saree</option>
           <option value="silk_saree">Silk Saree</option>
           <option value="dhoti">Dhoti</option>
           <option value="towel">Towel</option>
       </select>
   </div>
   
         <div class="inputBox">
            <span>product price (required)</span>
            <input type="number" min="0" class="box" required max="9999999999" placeholder="enter product price" onkeypress="if(this.value.length == 10) return false;" name="price">
         </div>
        <div class="inputBox">
            <span>image 01 (required)</span>
            <input type="file" name="image_01" accept="image/jpg, image/jpeg, image/png, image/webp" class="box" required>
        </div>
        <div class="inputBox">
            <span>image 02 (required)</span>
            <input type="file" name="image_02" accept="image/jpg, image/jpeg, image/png, image/webp" class="box" required>
        </div>
        <div class="inputBox">
            <span>image 03 (required)</span>
            <input type="file" name="image_03" accept="image/jpg, image/jpeg, image/png, image/webp" class="box" required>
        </div>
         <div class="inputBox">
            <span>product details (required)</span>
            <textarea name="details" placeholder="enter product details" class="box" required maxlength="500" cols="30" rows="10"></textarea>
         </div>
   <input type="submit" value="Add the product" name="add_product" class="btn" align="center">
</form>

<script>
    document.getElementById('product_type').addEventListener('change', function() {
        var categoryDiv = document.getElementById('category_div');
        var description = document.getElementById('description');

        if (this.value === 'machinery') {
            // Hide the category input and set its value to empty
            categoryDiv.style.display = 'none';
            document.getElementById('category').value = '';
            description.style.display = 'block';
        } else {
            // Show the category input
            categoryDiv.style.display = 'block';
            description.style.display = 'block';
        }
    });
</script>


</section>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>