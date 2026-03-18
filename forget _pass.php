<?php
// Assuming your database connection details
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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $email = $_POST["email"];

    // Check if the email exists in the database
    $checkEmailQuery = "SELECT * FROM wev_reg WHERE email = '$email'";
    $result = $conn->query($checkEmailQuery);

    if ($result->num_rows > 0) {
        // Generate a unique token
        $token = bin2hex(random_bytes(32));

        // Update the database with the token
        $updateTokenQuery = "UPDATE wev_reg SET reset_token = '$token' WHERE email = '$email'";
        $conn->query($updateTokenQuery);

        // Send an email with a link to reset the password (you should implement this part)

        // For demo purposes, let's display the reset token
        echo "Reset Token: $token";
    } else {
        echo "Email not found";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Head content goes here -->
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <form method="post" action="<?php echo $_SERVER['localhost']; ?>">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <input type="submit" name="submit" value="Reset Password">
        </form>
    </div>
</body>
</html>
