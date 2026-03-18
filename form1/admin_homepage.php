<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <title>Homepage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .welcome-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
        }
       .edit{
        background-color: black;
        color: white;
       } 
       .edit:hover{
        background-color: blue;
        color: block;
       }
       table{
        height:300px;
        width:100%;
        margin: 100px 0px;
       }
    </style>
</head>
<div class="navbar">
    <a href="#" class="dashboard-link">Dashboard</a>
    <a href="#" class="user-details-link">User Details</a>
    <a href="#" class="post-order-link">Post Order</a>
    <a href="#" class="order-details-link">Order Details</a>
    <a href="#" class="rating-link">Rating</a>
    <a href="#" class="logout">Logout</a>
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
?>

    <?php
    $connection = mysqli_connect("localhost", "root", "", "weaveradmin");
    $query = "SELECT * FROM wev_reg";
    $query_run = mysqli_query($connection, $query);
    ?>

    <table cellspacing="0" border="1" cellpadding="3">
        <thead>
            <tr>
                <th>ID</th>
                <th>FullName</th>
                <th>Age</th>
                <th>Gender</th>
                <th>PhoneNo</th>
                <th>Address</th>
                <th>Email</th>
                <th>Wages</th>
                <th>Savings</th>
                <th>Loan Information</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(mysqli_num_rows($query_run) > 0)
            {
                while($row = mysqli_fetch_assoc($query_run))
                {
            ?>
            <tr>
                <td><?php echo $row['id'];?></td>
                <td><?php echo $row['fname'];?>&nbsp;<?php echo $row['lname'];?></td>
                <td><?php echo $row['age'];?></td>
                <td><?php echo $row['gender'];?></td>
                <td><?php echo $row['number'];?></td>
                <td><?php echo $row['address'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['wages'];?></td>
                <td><?php echo $row['savings'];?></td>
                <td><?php echo $row['loaninformation'];?></td>
                <td>
                    <form action="register_edit.php" method="POST">
                        <input type="hidden" name="edit_id" value="<?php echo $row['id'];?>">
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
            <?php
            }
        }
        else{
            echo "No Record Found"; 
        }
        ?>
        </tbody>
    </table>
        