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

</head>
<body>
<?php
include 'config.php';
session_start();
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
         <th>buyerid</th>
         <th>image</th>
         <th>rating</th>
         <th>feedback</th>
      </thead>

      <tbody>

<?php
$buyer_id = $_SESSION["user_id"];
$sql = "SELECT buyer_id,image,rating,feedback FROM rating WHERE seller_id = '$seller_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?php echo $row['buyer_id']; ?></td>
            <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php 
                // Print star symbols for rating
                $rating = intval($row['rating']); // Convert rating to integer
                for ($i = 0; $i < 5; $i++) {
                    if ($i < $rating) {
                        echo "<i class='fas fa-star'></i>"; // Filled star
                    } else {
                        echo "<i class='far fa-star'></i>"; // Empty star
                    }
                }
            ?></td>
            <td><?php echo $row['feedback']; ?></td>
        </tr>

        <?php
        };    
      }
   ?>
 </tbody> </table>  


</section>
</div>

<!-- custom js file link  -->
<script src="js/script.js"></script>
</body>
</html>

 
