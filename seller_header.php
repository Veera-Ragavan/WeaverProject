<?php
// Include protection mechanism to ensure the user is logged in

// Include header
include 'config.php';
// Check if the user is logged in and is a seller (you may need to adapt this based on your login mechanism)


// Include database connection
$conn = new mysqli("localhost", "root", "", "weaveradmin"); // Update with your database credentials

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in seller's ID from the session
$seller_id = $_SESSION["user_id"];

// Fetch seller's profile information
$sql = "SELECT * FROM users WHERE id = '$seller_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
}
?>
<header class="header">
    <div>
    <a href="#" class="logo">Welcome Seller</a>
    </div>
<div class="flex1">

<nav class="navbar">
   <a href="post_product.php">Post Products</a>
   <a href="view_products.php">View Products</a>
   <a href="view_orders.php">Order List</a>
   <a href="seller_rating.php">Feedbacks</a>
   <img src="uploaded_img/user.png" class="user-pic" onclick="toggleMenu()"> 
   

   </div>
            <div class="sub-menu-wrap" id="subMenu">
               <div class="sub-menu">
                  <div class="user-info">
                     <img src="uploaded_img/user.png">
                    <?php
                    echo "<h2>" .$row["name"]. "</h2>";
                    ?>
                  </div>
                  <hr>
   
                  <a href="seller_profile.php" class="sub-menu-link">
                     <img src="uploaded_img/profile.png">
                     <p>Profile</p>
                     <span>></span>
                  </a>
                  <a href="log.html" class="sub-menu-link">
                     <img src="uploaded_img/logout.png">
                     <p>Logout</p>
                     <span>></span>
                  </a>
               </div>
            </div>
         </nav>
         <script>
            let subMenu = document.getElementById("subMenu");
   
            function toggleMenu(){
               subMenu.classList.toggle("open-menu");
            }
            </script>
   </header>
</nav>

<?php
$buyer_id = $_SESSION["user_id"];
$sql = "SELECT * FROM cart WHERE buyer_id = '$buyer_id'";
$result = $conn->query($sql);
$row_count = mysqli_num_rows($result);

?>

</header>