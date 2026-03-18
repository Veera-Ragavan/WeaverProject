<!-- header.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Website Title</title>
    <link rel="stylesheet" href="style.css"> <!-- Include your stylesheets -->
    <!-- Include any additional meta tags, stylesheets, or scripts here -->
</head>
<body>

<header>
    <nav>
        <ul>
            <li><a href="wev_home.php">Home</a></li>
    
            <!-- Add more navigation links as needed -->
            <?php
            // Check if the user is logged in and display appropriate links
            if (isset($_SESSION["user_id"])) {
                echo '<li><a href="log.php">Logout</a></li>';
            } else {
                echo '<li><a href="log.php">Login</a></li>';
                echo '<li><a href="reg.php">Register</a></li>';
            }
            ?>
        </ul>
    </nav>
</header>

<main>
