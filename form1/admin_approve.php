<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
<h1 class="text-center  text-white bg-dark col-md-12">PENDING LIST</h1>
<table class="table table-bordered col-md-12">
<thead>
<tr>
<th scope="col">ID</th>
<th scope="col">First Name</th>
<th scope="col">Last Name</th>
<th scope="col">Age</th>
<th scope="col">Gender</th>
<th scope="col">Number</th>
<th scope="col">Address</th>
<th scope="col">Email</th>
<th scope="col">Action</th>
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
<th><?php echo $row['id']; ?></th>
<th><?php echo $row['fname']; ?></th>
<th><?php echo $row['lname']; ?></th>
<th><?php echo $row['age']; ?></th>
<th><?php echo $row['gender']; ?></th>
<th><?php echo $row['number']; ?></th>
<th><?php echo $row['address']; ?></th>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<form action="admin_approve.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>"/>
<input type="submit" name="approve" value="Approve">
<input type="submit" name="delete" value="Decline"> 
</form>
</td>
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
    header("location:admin_approve.php");
}
if(isset($_POST['delete']))
{
    $id = $_POST['id'];
    $select = "DELETE FROM wev_reg WHERE id = '$id' ";
    $resut = mysqli_query($conn,$select);
    header("location:admin_approve.php");
}
?>
<br>
<h1 class="text-center  text-white bg-success col-md-12">APPROVED LIST </h1>
<table class="table table-bordered col-md-12">
<thead>
<tr>
<th scope="col">ID</th>
<th scope="col">Full Name</th>
<th scope="col">Age</th>
<th scope="col">Gender</th>
<th scope="col">Number</th>
<th scope="col">Address</th>
<th scope="col">Email</th>
<th scope="col">Status</th>
</tr>
</thead>
<?php 
$query = "SELECT * FROM  wev_reg WHERE status = 'Approved' ORDER BY id ASC";
$result = mysqli_query($conn,$query);
while($row = mysqli_fetch_array($result))  
{?>
<tbody>
<tr>
<th><?php echo $row['id']; ?></th>
<td><?php echo $row['fname'];?>&nbsp;<?php echo $row['lname'];?></td>
<th><?php echo $row['age']; ?></th>
<th><?php echo $row['gender']; ?></th>
<th><?php echo $row['number']; ?></th>
<th><?php echo $row['address']; ?></th>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
    <form action="register_edit.php" method="POST">
        <input type="hidden" name="edit_id" value="<?php echo $row['id'];?>">
        <button type="submit" class="edit" name="edit_btn" >EDIT</button>
    </form>
</td>
</tr>
</tbody>
<?php } ?>
</table>
</body>
</html>