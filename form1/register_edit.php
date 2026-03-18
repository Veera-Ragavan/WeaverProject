<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register_edit1.css">
    <style>
       .edit_form {
    background-color: #f1a5a5;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
body{
    background-color: cyan;
}
    </style>
</head>
<body>
    <div class="container">
<div class="update_profile">
    <h5>Edit Admin Profile</h5>
</div>
<div class="edit_form">


<?php
$connection=mysqli_connect("localhost", "root", "", "weaveradmin");
if(isset($_POST['edit_btn']))
{
    $id = $_POST['edit_id'];
    $query = "SELECT * FROM wev_reg WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);
    
    foreach($query_run as $row)
    {
        ?>
        <form  action = "reg_wev.php" method="POST">
            <input type="hidden" name="edit_id" value="<?php echo $row['id'] ?>" class="box">
            <input type="hidden" name="fname" value="<?php echo $row['fname'] ?>" class="box">
            <div class="form_group">
                <span>Name</span>
                <input type="text" name="fname"  value="<?php echo $row['fname']?>" class="box">
            </div>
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
        <!-- Add options for other months -->
    </select>
    <div class="form_group">
            <div class="form_group">
                <span>Mothly Wages</span>
                <input type="text" name="edit_wages"  value="<?php echo $row['wages'] ?>" class="box">
            </div>
            <div class="form_group">
                <span>Savings</span>
                <input type="text"  name="edit_savings" value="<?php echo $row['savings'] ?>" class="box">
            </div>
            <div class="form_group">
                <span>Loan Information</span>
                <input type="text"  name="edit_loaninformation" value="<?php echo $row['loaninformation'] ?>" class="box">
            </div>
            <a href="admin_home.php" class="update_button">CANCEL</a>
            <button type='submit' name='updatebtn' class="update_button">Update</button>
        </form>
    <?php
    }
}
?>
</div>
</div>
</body>
</html>