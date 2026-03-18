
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
?>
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
    <a href="admin_home.php" class="user-details-link">Weavers Details</a>
    <a href="admin_feedback.php" class="rating-link">FeedBack</a>
    <a href="admin_process_loan.php" class="rating-link">Weavers Loan Request</a>
    <a href="admin_report.php" class="rating-link">Report</a>
    <a href="admin_login.php" class="logout">Logout</a>
</div>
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
if(isset($_POST['search']) OR isset($_POST['search'])){
     $search_box = $_POST['search'];
     $select_products = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE fname LIKE '%{$search_box}%'"); 
     if(mysqli_num_rows($select_products) > 0){
      while($row = mysqli_fetch_assoc($select_products)){
        ?>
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
     <?php
           }
        }else{
           echo '<p class="empty">no products found!</p>';
        }
     }
     ?>



</table><br>
    </body>
    </html>
