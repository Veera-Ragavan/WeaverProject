<?php
session_start();
// Check if the user is not logged in, redirect to the login page
if (!isset($_SESSION["user_id"])) {
    header("Location: log.php");
    exit();
}

// Check if the user has the correct role for this page
$allowed_roles = ["buyer", "seller"];
if (!in_array($_SESSION["role"], $allowed_roles)) {
    // Redirect to a page indicating insufficient privileges
    header("Location: insufficient_privileges.php");
    exit();
}
?>
