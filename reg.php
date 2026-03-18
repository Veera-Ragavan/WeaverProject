<?php

session_start();
$conn=mysqli_connect("localhost", "root", "", "weaveradmin");
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $role = mysqli_real_escape_string($conn,$_POST['role']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn,$_POST['confirm_password']);

// Check for existing email (you may need to modify this based on your database structure)
    $conn = new mysqli("localhost", "root", "", "weaveradmin");
    $existing_email_query = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($existing_email_query);

    if ($result->num_rows > 0) {
        echo "Email address is already registered";
    }

    $conn->close();

    // If there are validation errors, display them
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    } else {
        $conn = new mysqli("localhost", "root", "", "weaveradmin");
        // Hash the password before storing it in the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Connect to your database (replace with your connection details)
        

        // Insert user into the database
        $query = "INSERT INTO users (name, phone, email, role, password) VALUES ('$name', '$phone', '$email', '$role', '$hashed_password')";

        if ($conn->query($query) === TRUE) {
            header("location:log.php");
        } else {
            echo "Error: " . $query . "<br>" . $conn->error;
        }

        $conn->close();
    }
}
?>

