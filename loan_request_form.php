<?php
include 'config.php';

session_start();
$user_id = $_SESSION['user_id'];

// Check if the user is logged in
if (!isset($user_id)) {
    header('location: login_wev.php');
    exit();
}
$fetch = [];

$conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$select = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE id = '$user_id'") or die('Query failed: ' . mysqli_error($conn));

if (mysqli_num_rows($select) > 0) {
    $fetch = mysqli_fetch_assoc($select);
}

// Initialize message variables
$message = '';
$messageColor = '';

// Process Loan Request if Form is Submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employeeName = $fetch['fname'];
    $loanAmount = $_POST["loan_amount"];
    $reason = $_POST["reason"];

    // Insert the loan request into the database
    $insertSql = "INSERT INTO loan_request (user_id, employee_name, loan_amount, reason, status) 
                  VALUES ('$user_id', '$employeeName', $loanAmount, '$reason', 'pending')";
    $conn->query($insertSql);

    // Check if a similar pending notification exists
    $checkNotificationSql = "SELECT id FROM user_notifications 
                             WHERE user_id = '$user_id' 
                             AND message = 'Your loan request has been submitted and is pending approval.' 
                             AND status = 'pending'";
    $existingNotification = mysqli_query($conn, $checkNotificationSql);

    if (mysqli_num_rows($existingNotification) == 0) {
        // If no similar notification exists, insert a new one
        $notificationSql = "INSERT INTO user_notifications (user_id, message, status) 
                            VALUES ('$user_id', 'Your loan request has been submitted and is pending approval.', 'pending')";
        $conn->query($notificationSql);

        $message = "Loan Request Submitted Successfully. You will be notified once the request is approved or rejected.";
        $messageColor = 'green';
    } else {
        // If a similar notification exists, update its status
        $updateNotificationSql = "UPDATE user_notifications 
                                  SET status = 'pending' 
                                  WHERE user_id = '$user_id' 
                                  AND message = 'Your loan request has been submitted and is pending approval.'";
        $conn->query($updateNotificationSql);

        
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Request Form</title>
    <style>
        * {
          padding: 0px;
          margin: 0px;
          box-sizing: border-box;  
        }

        .message-container {
            text-align: center;
            padding: 10px;
            margin: 30px 0;
            color: <?php echo $messageColor; ?>;
            color: blue;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
             margin-bottom: 10px;
             font-weight: 800;
        }
        input, textarea {
            padding: 8px;
            margin-bottom: 15px;
        }
        .click{
            background-color: green;
            color: white;
            padding: 10px 10px;
            width: 200px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left:100px;
            margin-top: 30px;
            display: inline-block; /* Add this line to make the buttons inline */
        }
        
        li{
    list-style-type: none;
    font-size: 20px;
    font-weight: 800;
    border: 1px solid transparent;
    width: 200px;
}
ul li{
    padding: 10px 10px;
}
ul li:hover{
    color: blue;
    background-color: rgba(221, 194, 194, 0.942);
}
a{
    text-decoration: none;
    width: 100%;
    color: purple;
}
a:hover{
    color: black;
}
.navbar{
    height: 700px;
    width: 200px;
    background-color: black;
}
.heading{
    width: 100%;
    height: 50px;
    background-color: rgb(23, 131, 202);
    padding: 10px 50px;
    color: white;
    overflow-x: hidden;
    overflow-y: hidden;
}
.container{
    display:flex;
    flex-direction: row;
}
 .loan{
    width: 500px;
    margin: 100px;
    padding: 20px 50px;
    background-color: cyan;
 }   
    

    </style>
</head>

<body>
<div class="heading">
        <div class="title">
           <h2>Weaver</h2 >
          </div>
    </div>
    <div class="container">
        <div class="navbar">
            <ul>
                <li><a href="weaver_home.php">HOME</a></li>
               <li><a href="profile.php">PROFILE</a></li>
               <li><a href="wev_feedback.html">FEEDBACK</a></li>
               <li><a href="loan_details.php">LOAN DETAILS</a></li>
               <li><a href="view_salary.php">REPORT</a></li>
               <li><a href="query.php">QUERIES FORM</a></li>
               <li><a href="login_wev.php">LOGOUT</a></li>
            </ul>
         </div>

   

    <h1 align="center">Welcome, <?php echo $fetch['fname']; ?>!</h1>
    
    <div class="loan">
    <div class="message-container">
        <?php echo $message; ?>
    </div>
    <!-- Display New Loan Request Form -->
    <h3 align="center">New Loan Request Form</h3><br>
    <form method="post" action="">
        <!-- Loan Request Form Fields -->
        <label for="loan_amount">Loan Amount:</label>
        <input type="text" name="loan_amount" required>

        <label for="reason">Reason for Loan:</label>
        <textarea name="reason" required></textarea>
        <button type="submit" class="click">Submit Loan Request</button>
        <!-- <button onclick()="weaver_home.php" class="go">Go Back</button> -->
        </div>
    </form>
    </div>
    

</body>

</html>
