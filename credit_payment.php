<?php
session_start();
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve credit card details from the form
    $card_number = $_POST['card_number'];
    $expiration_date = $_POST['expiration_date'];
    $cvv = $_POST['cvv'];
    $cardholder_name = $_POST['cardholder_name'];
   
// Connect to your database (replace these values with your actual database credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "weaveradmin";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assume the order ID is passed as a parameter or stored in a session variable
$order_id = $_SESSION['user_id'];

// Update the order status to 'paid' in the database
$sql = mysqli_query($conn,"UPDATE order_seller SET payment_status = 'paid' WHERE order_id = '$order_id'");
// Close connection
$conn->close();

    // Simulate database storage (replace with actual database operations)
    // Here, we are just displaying the received data
    echo json_encode([
        'success' => true
    ]);
} else {
    // Invalid request
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method'
    ]);
}
?>
