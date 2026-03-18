<?php
// Database connection parameters
$servername = "localhost";
$username = "root"; // Change this to your database username
$password = ""; // Change this to your database password
$dbname = "weaveradmin"; // Change this to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error)
{
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Escape user inputs for security
    $weaverName = ($_POST['weaver_name']);
    $companyName = ($_POST['company_name']);
    $queries = ($_POST['queries']);

    // Insert data into database
    $sql = "INSERT INTO queries (weaver_name, company_name, queries) VALUES ('$weaverName', '$companyName', '$queries')";

    if ($conn->query($sql) === TRUE)
   {
        $message[] = "<p>Query submitted successfully</p>";
    }
    else
    {
        $message[] = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback Form</title>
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

body
   {
  background-repeat: no-repeat;
  background-size: cover;

   }

    .content {
        height: 500px;
        max-width: 500px;
        min-width: 500px;
        margin: 20px auto;
        background-color: lightblue;
        padding: 20px;
        font-size: 20px;
        font-weight: bold;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        font-family: Arial, Helvetica, sans-serif;
    }

    .content h2 {
        margin-top: 5px;
        color: #333;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .form-group input[type="text"],
    .form-group textarea {
        width: 100%;
       
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    .form-group textarea {
        height: 100px;
    }

    .form-group input[type="submit"] {
        background-color: #F08080;
        color: black;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .form-group input[type="submit"]:hover {
        background-color: ;
    }
    .message{
    border: 1px solid red;
    width:210px;
    padding:10px 50px;
    border-radius: 6px;
    background-color: green;
    color:white;
    margin: 0px auto;
}
.body{
    margin: 0px 300px;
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
?>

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
     <div class="body">
     <?php
    if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
     <div class="content">
    <h2><b><i>Query Form</i></b></h2><br>
    <form action="" method="POST">
        <div class="form-group">
            <label for="weaver-name">Weaver Name:</label>
            <input type="text" id="weaver_name" name="weaver_name" required>
        </div>
        <div class="form-group">
            <label for="company-name">Company Name:</label>
            <input type="text" id="company_name" name="company_name" required>
        </div>
        <div class="form-group">
            <label for="queries">Queries:</label>
            <textarea id="queries" name="queries" required></textarea>
        </div>
        <div class="form-group">
            <input type="submit" value="Submit" align="center">
        </div>
    </form>
</div>
</div>
    </div>
</body>
</html>

