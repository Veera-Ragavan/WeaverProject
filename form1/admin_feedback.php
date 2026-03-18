<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>feedback-records</title>
    <style>
        *{
            padding: 0px;
            margin: 0px;
        
        }
        th{
            background-color: blue;
            color: white;

        }
        table{
            margin: 40px auto;
            background-color: ;
            border: 1px solid gray;
            padding: 10px 10px;
        }
        tr td{
            padding: 10px 10px;

        }
        h2{
            margin: 40px 580px;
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
    </style>
</head>
<body>
<div class="navbar">
    <h3>Admin panel</h3><br><br>
    <a href="admin_home.php" class="user-details-link">Weavers Details</a>
    <a href="admin_feedback.php" class="admin_feedback.php">Feedback</a>
    <a href="admin_process_loan.php" class="rating-link"> Weavers loan request</a>
    <a href="admin_report.php" class="rating-link">Report</a>
    <a href="admin_login.php" class="logout">Logout</a>
  </div>
</body>
</html>



<?php
$conn = new mysqli("localhost", "root", "", "weaveradmin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM feedback";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Feedback Data</h2>";
    echo "<table border='1'>
        <tr>
                <th>ID</th>
                <th>Employee Name</th>
                <th>Quality</th>
                <th>Poor Comments</th>
                <th>Feedback</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["employee_name"] . "</td>
                <td>" . $row["quality"] . "</td>
                <td>" . $row["poor_comments"] . "</td>
                <td>" . $row["feedback"] . "</td>
            </tr>";
    }

    echo "</table>";
} else {
    echo "No feedback data available.";
}

$conn->close();
?>
