<?php
session_start();
$conn=mysqli_connect("localhost", "root", "", "weaveradmin");
if (isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($conn,$_POST['fname']);
    $lname = mysqli_real_escape_string($conn,$_POST['lname']);
    $gender = mysqli_real_escape_string($conn,$_POST['gender']);
    $age = mysqli_real_escape_string($conn,$_POST['age']);
    $number = mysqli_real_escape_string($conn,$_POST['number']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $upswd1 =  mysqli_real_escape_string($conn,$_POST['upswd1']);
    $upswd2 =  mysqli_real_escape_string($conn,$_POST['upswd2']);
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_img/'.$image; 
    $select = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE email = '$email' AND upswd1 = '$upswd1'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      echo "user already exist"; 
   }elseif($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
        $insert = mysqli_query($conn,"INSERT INTO `wev_reg`(fname, lname, gender, age, number, address, email, upswd1,image,status) VALUES('$fname', '$lname', '$gender', '$age', '$number', '$address', '$email', '$upswd1', '$image', 'Pending')") or die('query failed');
        if($insert) {
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'registered successfully!';
            header("location:login_wev.php");
        }else {
            $message[] = 'registeration failed!';
        }

        
    }

}

