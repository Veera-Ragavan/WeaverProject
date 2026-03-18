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
        $message[] = "<p>Feedback Submitted Successfully</p>";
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
<link rel="stylesheet" src="style.css">
<title>Feedback Form</title>
<style>
*{
    margin: 0%;
    padding: 0%;
    box-sizing: border-box;
}

body
   {
    background: linear-gradient(rgba(0,0,0,0.75),rgba(0,0,0,0.75)), url(./images/question.jpg);
  background-repeat: no-repeat;
  background-size: cover;
  background-attachment: fixed;
   }

    .container {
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
    }

    .container h2 {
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

ul,li,a{
    text-decoration: none;
    list-style-type: none;
    display: inline;
    padding: 50px 1rem;
    color: white;
    font-size: 1.5rem;
}
.header{
    height: 100px;
    display: flex;
    flex-direction: row;
    justify-content: space-around;
    padding-top: 50px;
    background-color: #1995AD;
}
.title{
    margin-bottom: 10px;
}
.message{
    border: 1px solid red;
    width:300px;
    padding:10px 50px;
    border-radius: 6px;
    background-color: green;
    color:white;
    margin: 0px auto;
}
.body{
    margin: 20px 250px;
}
.title::first-letter{
    color: white;
}
</style>
</head>
<body>
<div class="header">
        <div class="title">
            <h1>Weaver's Committee</h1>
        </div>
    <div class="menu-bar">
        <ul>
            <li><a href="society.html">Home</a></li>
            <li><a href="query1.php">Query Form</a></li>
            <li><a href="nalavariyam.html">Welfare Board</a></li>
            <li><a href="user.php">Solved Query</a></li>
            <li><a href="com-log.php">logout</a></li>
        </ul>
    </div>
</div>
<div class="body">
     <?php
    if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
<div class="container">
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
</body>
</html>

