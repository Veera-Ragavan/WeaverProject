<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminPanel</title>
    <style>
        body {
      font-family: Arial, sans-serif;
      background-color: gainsboro;
      margin: 0;
      padding: 0;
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
    .pending{
        margin:50px 0px;
        background-color: white;
        

    }
    .pending td,th{
        padding:0px 20px;

    }
    .approve{
        margin:50px 0px;
        background-color: white;
    }
    thead{
        background-color: black;
        color: white;

    }
    .container{
        height:100%;
        width:100%;


    }
    .edit{
        background-color: green;
        color: white;
    }
    .delete{
        background-color: red;
        color: white;
    }
    button a{
        color: red;
        
    }
    .logout {
      margin: 50px 0px;
      float: right;
      background-color: #e74c3c;
    }
    .search-bar {
      float: right;
      margin-right: 30px;
     }
     input[type="text"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    input[type="submit"] {
      background-color: #4caf50;
      color: white;
      cursor: pointer;
      border: none;
      border-radius: 4px;
      padding: 10px;
    }

    input[type="submit"]:hover {
      background-color: blue;
    }
    h2{
        margin:0px 400px;
    }
    </style>
</head>
<body>
<div class="navbar">
    <h3>Admin Panel</h3>
    <a href="#" class="user-details-link">Weavers Details</a>
    <a href="admin_feedback.php" class="rating-link">FeedBack</a>
    <a href="admin_process_loan.php" class="rating-link">Weavers Loan Request</a>
    <a href="admin_report.php" class="rating-link">Report</a>
    <a href="admin_login.php" class="logout">Logout</a>
  </div>
  <?php 
session_start();
if(isset($_SESSION['success']) && $_SESSION['success_code'] !='')
{
    echo'<div>'.$_SESSION['success'].'</div>';
    unset($_SESSION['success']);
    unset($_SESSION['success_code']);
}
if(isset($_SESSION['status']) && $_SESSION['status_code'] !='')
{
    echo'<div>'.$_SESSION['status'].'</div>';
    unset($_SESSION['status']);
    unset($_SESSION['status_code']);

}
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

    ?>
       
<body>
    <div class="container">
    <div id="user-details" class="container user-details">
    
    <form method="post" action="admin_search.php">
        <div class="search-bar">
            <input type="text" name="search" placeholder="Search user...">
            <input type="submit" value="Search">
        </div>
    </form>
    <h2 align="center">PENDING LIST</h2>
    <br>
<table cellspacing="0" border="1" cellpadding="10" class="pending">
<thead>
<tr>
<th>ID</th>
<th>First Name</th>
<th>Last Name</th>
<th>Age</th>
<th>Gender</th>
<th>Number</th>
<th>Address</th>
<th>Email</th>
<th>Action</th>
</tr>
</thead>
<?php 
$conn=mysqli_connect("localhost","root","","weaveradmin");
$query = "SELECT * FROM  wev_reg WHERE status = 'Pending' ORDER BY id ASC";
$result = mysqli_query($conn,$query);
while($row = mysqli_fetch_array($result))  
{?>
<tbody>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fname']; ?></td>
<td><?php echo $row['lname']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['number']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<form action="admin_home.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>"/>
<input type="submit" name="approve" value="Approve" class="edit">
<td>
<input type="submit" name="delete" value="Decline" class="delete"> 
</td>
</td>
</form>
</tr>
</tbody>
<?php } ?>
</table>
<?php 
$conn=mysqli_connect("localhost","root","","weaveradmin");
if(isset($_POST['approve']))
{
    $id = $_POST['id'];
    $select = "UPDATE wev_reg SET status = 'Approved' WHERE id = '$id' ";
    $resut = mysqli_query($conn,$select);
}
if(isset($_POST['delete']))
{
    $id = $_POST['id'];
    $select = "DELETE FROM wev_reg WHERE id = '$id' ";
    $resut = mysqli_query($conn,$select);
}
?>
<br>

<h2 align="center">APPROVED LIST </h2>
<table cellspacing="0" border="1" cellpadding="10" class="approve">
<thead>
<tr>
<th scope="col">ID</th>
<th scope="col">Full Name</th>
<th scope="col">Age</th>
<th scope="col">Gender</th>
<th scope="col">Number</th>
<th scope="col">Address</th>
<th scope="col">Email</th>
<th scope="col">Wages</th>
<th scope="col">Savings</th>
<th scope="col">Loan Information</th>
<th colspan="2">Actions</th>
</tr>
</thead>
<?php 
$query = "SELECT * FROM  wev_reg WHERE status = 'Approved' ORDER BY id ASC";
$result = mysqli_query($conn,$query);
while($row = mysqli_fetch_array($result))  
{?>
<tbody>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fname'];?>&nbsp;<?php echo $row['lname'];?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['number']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['wages']; ?></td>
<td><?php echo $row['savings']; ?></td>
<td><?php echo $row['loaninformation']; ?></td>

<td>
    <form action="register_edit.php" method="POST">
        <input type="hidden" name="edit_id" value="<?php echo $row['id'];?>">
        <input type="hidden" name="fname" value="<?php echo $row['fname'];?>">
        <button type="submit" class="edit" name="edit_btn" >EDIT</button>
    </form>
</td>
<td>
    <form action="reg_wev.php" method="POST">
         <input type="hidden" name="delete_id" value="<?php echo $row['id'];?>">
         <button type="submit"  class="delete" name="delete_btn">DELETE</button>
        </form>
     </td>
</tr>
</tbody>
<?php } ?>
</table>
</div>
</body>
</html>