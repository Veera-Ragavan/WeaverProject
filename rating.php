<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating</title>
    <style>
        p{
            background-color: red;
        }
    </style>
</head>
<body>

<?php
session_start();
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
    if ($stmt->execute()) {
        // Feedback saved successfully
        echo '<p>"success"</p>';
    } else {
        // Error occurred while saving feedback
        echo "Error saving feedback: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
} else {
    echo "Rating, feedback, or product ID not found in form submission";
}

// Close the database connection
$conn->close();
?>
</body>
</html>