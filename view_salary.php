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
    height: 800px;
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
h3{
  position: relative;
  left: 1100px;
  bottom:20px;

}
.container{
    display:flex;
    flex-direction: row;
}
.content{
    margin: 100px 250px;
}
table th,td{
    padding: 1rem;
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
   width: 20%;
   margin:50px 250px;
   color: white;
 }
    </style>
</head>
<body>
<div class="heading">
      <div class="title">
         <h2>Weaver</h2 >
        </div>
        <?php
            if (isset($fetch['fname'])) {
                echo '<h3>Welcome ' . $fetch['fname'] . ' </h3>';
            }
         ?>
   </div>
<?php
include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login_wev.php');
};
$fetch = []; // Initialize $fetch as an empty array

$conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$month = isset($_POST['month']) ? $_POST['month'] : '';
$user_id = $_SESSION['user_id'];
// If no date is selected, retrieve data for all months
if (empty($month)) {
    $query = "SELECT * FROM `salary_details` WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die('Query failed: ' . mysqli_error($conn));
    }
}


?>
<div class="container" >
    <div class="navbar">
        <ul>
            <li><a href="weaver_home.php">HOME</a></li>
           <li><a href="profile.php">PROFILE</a></li>
           <li><a href="wev_feedback.html">FEEDBACK</a></li>
           <li><a href="loan_details.php">LOAN DETAILS</a></li>
           <li><a href="#">REPORT</a></li>
           <li><a href="query.php">QUERIES FORM</a></li>
           <li><a href="index.html">LOGOUT</a></li>
        </ul>
     </div>
     <div class="content" id="invoice">
<h1 align="center">SALARY REPORT</h1><br>
<table align="center"cellspacing="0" border="1" cellpadding="10" >
    <thead>
        <tr>
            <th>DATE</th>
            <th>WAGES</th>
            <th>SAVINGS DETAILS</th>
            <th>LOAN INFORMATION</th>
            <th>CURRENT SALARY</th>
        </tr>
    </thead>
<tbody>
    <?php
    $select = mysqli_query($conn, "SELECT * FROM `salary_details` WHERE user_id = '$user_id'") or die('Query failed: ' . mysqli_error($conn));
    if ($select && mysqli_num_rows($select) > 0) {
        // Loop through each distinct order ID
       $salary = 0;
        while ($row = mysqli_fetch_assoc($select)) {
        
 echo"<tr>";
 echo "<td>" . $row['month'] . "</td>";
 echo "<td>" . $row['wages'] . "</td>";
 echo "<td>" . $row['savings'] . "</td>";
 echo "<td>" . $row['loan_information'] . "</td>";
 echo "<td>" . $row['current_salary'] . "</td>";
 $salary += $row['wages'];
 echo "</tr>";
        }    
 echo "<tr>";
 echo "<td colspan='5'>Over All Income:Rs. "  .$salary.   "</td>";
 
       
    }
    
    echo "</tr>";
 ?>
</tbody>
</table>

<button class="btn" id="downloadPdf">Download As PDF</button>
</div>

</div>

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
