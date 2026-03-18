<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $employeeName = $_POST["employee_name"];
    $quality = isset($_POST["quality"]) ? $_POST["quality"] : "";
    $poorComments = isset($_POST["poor_comments"]) ? $_POST["poor_comments"] : "";
    $feedback = $_POST["feedback"];

    // Store the data in the database
    $conn = new mysqli("localhost", "root", "", "weaveradmin");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO feedback (employee_name, quality, poor_comments, feedback)
            VALUES ('$employeeName', '$quality', '$poorComments', '$feedback')";

    if ($conn->query($sql) === TRUE) {
        $message[] = "<p>Thank you for your feedback</p>";
    } else {
        $message[] = "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Feedback</title>
    <link rel="stylesheet" href=""> 
    <style>
        *{
            padding: 0px;
            margin: 0px;
            box-sizing: border-box;
        }

.feedback_form {
    width: 700px;
    margin: 50px auto;
    background-color: gray;
    padding: 0px 30px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    text-align: left;
}

label {
    display: block;
    margin-bottom: 10px;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
}

input[type="radio"] {
    margin-right: 8px;
}

#additionalComments {
    display: none;
}

button {
    background-color: #4caf50;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin:50px 250px;
}
.exe{
    color: yellow;
}
.good{
    color: green;
}
.ave{
    color: blue;
}
.poor{
    color: red;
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
    height: 600px;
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

#quality{
        height: 40px;
        width: 15px;
    
    }
    #additionalComments {
        display:none;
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
    </style>
</head>
<body>
    <div class="heading">
        <div class="title">
           <h2>Weaver</h2 >
          </div>
    </div>
    <div class="container">
        <div class="navbar">
            <ul>
                <li><a href="weaver_home.php">HOME</a></li>
               <li><a href="profile.php">PROFILE</a></li>
               <li><a href="#">FEEDBACK</a></li>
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
        <div class="feedback_form">
            <h2 align="center">Employee Feedback</h2><br><br>
            <form action="" method="POST">
                <label for="employee_name">Employee Name:</label>
                <input type="text" id="employee_name" name="employee_name" required><br><br>
                <label>How was our Thread quality:</label><br><br>
                    <input type="radio" name="quality" id="quality" value="excellent"><span class="exe">Excellent</span>
                    <input type="radio" name="quality" id="quality"  value="good" ><span class="good">Good</span>
                    <input type="radio" name="quality" id="quality"  value="average" ><span class="ave">Average</span>
                    <input type="radio" name="quality" id="quality" value="poor" id="poorOption"><span class="poor">poor</span><br><br>
                    <div id="additionalComments" >
                        <label for="poor_comments">Why is the quality poor(What is this reason?):</label>
                        <textarea name="poor_comments" id="poor_comments" rows="4"></textarea><br>
                    
                    </div>
                <label for="feedback">Feedback:</label>
                <textarea name="feedback" id="feedback" rows="4" required></textarea><br>

                <button type="submit" name="submit_feedback">Submit Feedback</button>
            </form>
        </div>
    </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var qualityRadio = document.getElementsByName('quality');
            var additionalComments = document.getElementById('additionalComments');
    
            function toggleComments() {
                if (qualityRadio[3].checked) {  // 'poor' radio button
                    additionalComments.style.display = 'block';
                } else {
                    additionalComments.style.display = 'none';
                }
            }
    
            for (var i = 0; i < qualityRadio.length; i++) {
                qualityRadio[i].addEventListener('change', toggleComments);
            }
    
            // Trigger the change event initially to handle the default state
            toggleComments();
        });
    </script>

    
    
</body>
</html>

