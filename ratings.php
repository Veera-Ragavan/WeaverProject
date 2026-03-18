



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Star Rating System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link  -->
    <link rel="stylesheet" href="style1.css">
  <style>
body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
}

h1 {
  text-align: center;
}

form {
  text-align: center; /* Center align the form content */
  max-width: 500px; /* Set maximum width for the form */
  margin: 0 auto; /* Center the form horizontally */
  padding: 20px;
  background-color: #d48398; /* Set background color */
  border-radius: 10px; /* Add border radius */
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Add box shadow for depth */
}

.star-rating {
  text-align: center;
}

.star {
  font-size: 34px;
  color: #ccc;
  cursor: pointer;
  transition: color 0.2s;
}

.star.active {
  color: orange;
}

#rating-message {
  text-align: center;
  margin-top: 10px;
  color: green;
}

textarea {
  width: 100%;
  max-width: 100%;
  padding: 10px;
  box-sizing: border-box;
  border: 1px solid #ccc;
  border-radius: 5px;
  resize: vertical;
  margin-top: 10px; /* Add margin to separate from other elements */
}

label {
  display: block;
  text-align: center;
}

input[type="submit"] {
  margin-top: 20px; /* Increase margin for spacing */
  padding: 10px 20px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.2s;
}

input[type="submit"]:hover {
  background-color: #0056b3;
}

input[type="submit"]:focus {
  outline: none;
}


  </style>
 
</head>
<body>
  
<?php 
session_start();
include 'header2.php'; ?>

<h1>FEEDBACK AND RATING</h1>;
<div class="container"> 
 
  <?php


@include 'config.php';

if(isset($_POST['rating'], $_POST['feedback'], $_POST['id'], $_POST['img'])) {
    // Get rating, feedback, and product ID values from the form submission
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];
    $seller_id = $_POST['id'];
    $image1 = $_POST['img'];

    // Retrieve the buyer ID from the session
    $buyer_id = $_SESSION['user_id'];

    // Prepare and bind the SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO rating (buyer_id, seller_id, image, rating, feedback) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisis", $buyer_id, $seller_id, $image1, $rating, $feedback);

    // Execute the statement
   // Execute the statement
   if ($stmt->execute()) {
    // Feedback saved successfully
    echo '<script>alert("Feedback submitted successfully!");</script>'; // Show alert message
} else {
    // Error occurred while saving feedback
    echo '<script>alert("Error saving feedback: ' . $conn->error . '");</script>'; // Show error message
}
    $stmt->close();
  } 
  
  // Close the database connection
  $conn->close();
    // Close the statement
 ?> 
<?php
@include 'config.php';

// Retrieve the seller's ID from the session

if(isset($_GET['image'])) {
  $image = $_GET['image'];
}
else{
  $image="";
}
           
            // Retrieve products from the database
            $select_products = mysqli_query($conn, "SELECT seller_id,image_01 FROM `products` WHERE image_01='$image'");
            
            if(mysqli_num_rows($select_products) > 0){
              // Image identifier matches a product, retrieve the product ID
              $row = mysqli_fetch_assoc($select_products);
              $seller_id = $row['seller_id'];
              $image1 =$row['image_01'];

              
              ?>
    
  
    <form action="" method="post">
    <input type="hidden" name="id" value="<?php echo $seller_id; ?>">
    <input type="hidden" name="img" value="<?php echo $image1; ?>">
              <div class="box">  
    <div class="star-rating" data-rating="0">
        <h2><label for="rating">Rating:</label></h2>
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
    </div>
    <div id="rating-message"></div>
    <input type="hidden" id="rating-value" name="rating">
    <div>
        <h2><label for="feedback">Feedback:</label></h2>
        <textarea id="feedback" name="feedback" rows="4" cols="50"></textarea>
    </div>
    <br>
    <input type="submit" value="Submit">
</form>
<?php
} else {
    // Image identifier does not match any product, display an error message or redirect
    echo "Invalid product image.";
}
?>

<script>

document.addEventListener('DOMContentLoaded', function() {
  const stars = document.querySelectorAll('.star');
  const ratingMessage = document.getElementById('rating-message');
  const ratingForm = document.getElementById('rating-form');

  stars.forEach(star => {
    star.addEventListener('click', function() {
      const value = parseInt(this.getAttribute('data-value'));
      setRating(value);
    });
  });

  ratingForm.addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the default form submission

    const ratingValue = document.getElementById('rating-value').value;
    const feedbackValue = document.getElementById('feedback').value;

    saveRatingAndFeedback(ratingValue, feedbackValue);
  });

  function setRating(value) {
    stars.forEach(star => {
      if (parseInt(star.getAttribute('data-value')) <= value) {
        star.classList.add('active');
      } else {
        star.classList.remove('active');
      }
    });
    document.getElementById('rating-value').value = value; // Set the rating value in a hidden input field
  }

document.getElementById('ratingForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent form from submitting normally

        // Your code to handle form submission, e.g., AJAX request

        // Show alert box after successful submission
        alert("Thank you for your feedback on our product!");

        // You can also redirect the user to another page if needed
        // window.location.href = "thank-you-page.html";
    });
  });
</script>
<div>
</body>
</html>
