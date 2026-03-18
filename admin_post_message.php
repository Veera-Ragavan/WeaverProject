<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    // Save message to a file
    file_put_contents('messages.txt', $message . PHP_EOL, FILE_APPEND);
    header("Location: solution.php"); // Redirect back to admin page after posting
}
?>

