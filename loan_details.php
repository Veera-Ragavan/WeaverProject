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
            background-color: #4caf50;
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
 .content{
    margin: 100px;
}
 table th,td{
    padding: 1rem;
    border: 1px solid gray;
}
table th{
    background-color: cyan;
    color: black;
}
.table table tr:nth-child(even) {
        background-color: var(--bg-color);
    }
    .btn{
    height: 30px;
    background-color: black;
   width: 20%;
   margin:50px 250px;
   color: white;
 } 
 .loan1{
    background-color: pink; 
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

         <h1 align="center">Welcome, <?php echo $fetch['fname']; ?>!</h1><br><br>
<div class="content">
    
    <center>
        <h1>Your Loan Details </h1><br><br>
    <table align="center"cellspacing="0" border="1" cellpadding="10" >
        <tr>
        <th>DATE</th>
        <th>LOAN AMOUNT</th>
</tr>
<?php
$approvedLoanQuery = mysqli_query($conn, "SELECT response_timestamp,loan_amount,total_amount FROM approved_loans WHERE user_id = '$user_id'");

// Check if the query was successful
if ($approvedLoanQuery) {
    // Check if there are rows in the result set
    if (mysqli_num_rows($approvedLoanQuery) > 0) {
        // Fetch all rows from the result set
        $totalamount = 0;
        $total = 0;
        while ($row = mysqli_fetch_assoc($approvedLoanQuery)) {
            $totalamount += $row['total_amount'] ;
            echo "<tr>";
            echo "<td>" . $row['response_timestamp'] . "</td>";
            echo "<td>" . $row['loan_amount'] . "</td>";
            $total += $row['loan_amount'];
            echo "</tr>";
        }
         echo "<tr>";
        echo "<td colspan='2'>Total Loan Amount: " . $total . "</td>";
         echo "</tr>";
         echo "<tr>";
        echo "<td colspan='2'>Balance Amount: " . $totalamount . "</td>";
        echo "<tr>";
    } else {
        echo "<tr><td colspan='2'>No approved loan amount found for you.</td></tr>";
    }
} else {
    echo "<tr><td colspan='2'>Error fetching approved loan amount: " . mysqli_error($conn) . "</td></tr>";
}
?>

    
</table><br><br>
<button><a href="loan_request_form.php" class="loan1">Loan Request</a></button>
</div></div>

</center>

</body>
</html>
