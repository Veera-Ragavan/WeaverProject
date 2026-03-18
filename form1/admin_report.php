<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>report</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
         *{
    padding: 0px;
    margin: 0px;
    box-sizing: border-box;
}
body{
    align-items: center;
    
    /* background-color: gainsboro; */
}
.navbar {
      background-color: #333;
      padding: 15px;
      color: white;
      text-align: center;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      padding: 15px;
      margin: 0 10px;
      border-radius: 5px;
      
    }
    table{
        margin: 50px 0px;
    }
table th,td{
    padding:1rem 2rem ;
    border: 1px solid gray;
}
table th{
    background-color: black;
    color: white;
}
.table table tr:nth-child(even) {
        background-color: var(--bg-color);
    }
    .btn{
    height: 30px;
    background-color: black;
   width: 10%;
   margin:50px 250px;
   color: white;
 }
 
    </style>
</head>
<body>
<div class="navbar">
    <h3>Admin Panel</h3><br><br>
    <a href="admin_home.php" class="user-details-link">Weavers Details</a>
   
    <a href="admin_feedback.php" class="rating-link">FeedBack</a>
    <a href="admin_process_loan.php" class="rating-link">Weavers Loan Request</a>
    <a href="admin_report.php" class="rating-link">Report</a>
    <a href="admin_login.php" class="logout">Logout</a>
  </div>
   <?php
include 'config.php';
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$month = isset($_POST['month']) ? $_POST['month'] : '';


$query = "SELECT * FROM `salary_details` WHERE month = '$month'"; // Start with a generic query

$result = mysqli_query($conn, $query);
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}


// If no date is selected, retrieve data for all months
if (empty($month)) {
    $query = "SELECT * FROM `salary_details`";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die('Query failed: ' . mysqli_error($conn));
    }
}
?>
<div class="container" >
     <div class="content" id="invoice">
<h1 align="center">SALARY REPORT</h1><br>
<center>
<form method="post">
    <div class="form_group">
           
        <span>Month</span>
        <select name="month" id="month">
        <option value="">All Months</option>
        <option value="January"<?php if(isset($_POST['month']) && $_POST['month'] === 'January') echo ' selected'; ?>>January</option>
        <option value="February"<?php if(isset($_POST['month']) && $_POST['month'] === 'February') echo ' selected'; ?>>February</option>
        <option value="March"<?php if(isset($_POST['month']) && $_POST['month'] === 'March') echo ' selected'; ?>>March</option>
        <option value="April"<?php if(isset($_POST['month']) && $_POST['month'] === 'April') echo ' selected'; ?>>April</option>
        <option value="May"<?php if(isset($_POST['month']) && $_POST['month'] === 'May') echo ' selected'; ?>>May</option>
        <option value="June"<?php if(isset($_POST['month']) && $_POST['month'] === 'June') echo ' selected'; ?>>June</option>
        <option value="July"<?php if(isset($_POST['month']) && $_POST['month'] === 'July') echo ' selected'; ?>>July</option>
        <option value="Augest"<?php if(isset($_POST['month']) && $_POST['month'] === 'Augest') echo ' selected'; ?>>Augest</option>
        <option value="September"<?php if(isset($_POST['month']) && $_POST['month'] === 'September') echo ' selected'; ?>>September</option>
        <option value="October"<?php if(isset($_POST['month']) && $_POST['month'] === 'October') echo ' selected'; ?>>October</option>
        <option value="November"<?php if(isset($_POST['month']) && $_POST['month'] === 'November') echo ' selected'; ?>>November</option>
        <option value="December"<?php if(isset($_POST['month']) && $_POST['month'] === 'December') echo ' selected'; ?>>December</option>
    </select>
</div><br>
    <input type="submit" value="Filter"><br><br>
    
</form>
<table align="center"cellspacing="0" border="1" cellpadding="10" >
    <thead>
        <tr>
            <th>NAME</th>
            <th>DATE</th>
            <th>WAGES</th>
        </tr>
    </thead>
<tbody>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['month'] . "</td>";
            echo "<td>" . $row['wages'] . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
<button class="btn" id="downloadPdf">Download As PDF</button>
    </center>
<script>
    document.getElementById('downloadPdf').addEventListener('click', function()
        {
            const invoiceElement = document.getElementById('invoice');
            const options = {
                filename : 'view_salary.pdf',
                image: { type: 'jpeg', quality: 1.00 } ,
                html2canvas: { scale: 1 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'landscape' }
            
            };
            html2pdf().from(invoiceElement).set(options).save();
        });
</script>
</body>
</html>