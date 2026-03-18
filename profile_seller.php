<!-- profile_seller.php -->


<?php
// Include protection mechanism to ensure the user is logged in

// Include header
include 'config.php';
// Check if the user is logged in and is a seller (you may need to adapt this based on your login mechanism)
session_start();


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
    echo "<h2>Your Profile</h2>";
    echo "<p>Name: " . $row["name"] . "</p>";
    echo "<p>Email: " . $row["email"] . "</p>";
    // Additional profile details can be displayed here
    // Add an option to edit the profile if needed
} else {
    echo "<p>User not found.</p>";
}

// Close the database connection
$conn->close();

// Include footer
?>
