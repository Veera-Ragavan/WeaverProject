<?php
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

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO rating (rating) VALUES (?)");
$stmt->bind_param("i", $rating);

// Set parameter and execute
$rating = $_POST['rating'];

$stmt->execute();
$stmt->close();
$conn->close();
?>

