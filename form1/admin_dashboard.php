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

// Get the number of users
$sqlUsers = "SELECT COUNT(*) AS userCount FROM wev_reg";
$resultUsers = $conn->query($sqlUsers);
$userCount = ($resultUsers->num_rows > 0) ? $resultUsers->fetch_assoc()['userCount'] : 0;

// Get the number of products
$sqlProducts = "SELECT COUNT(*) AS productCount FROM wev_reg";
$resultProducts = $conn->query($sqlProducts);
$productCount = ($resultProducts->num_rows > 0) ? $resultProducts->fetch_assoc()['productCount'] : 0;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 800px;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 5px;
}

h2 {
    text-align: center;
}

.dashboard-stats {
    display: flex;
    justify-content: space-around;
}

.user-box,
.product-box {
    background-color: #3498db;
    color: white;
    padding: 20px;
    text-align: center;
    border-radius: 5px;
}

.user-box h3,
.product-box h3 {
    margin: 0;
}

.user-box p,
.product-box p {
    font-size: 24px;
    margin: 10px 0 0;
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
    table{
        margin:50px 30px;
    }
</style>
</head>
<body>
<div class="navbar">
    <h3>Dashboard</h3>
    <a href="admin_dashboard.php" class="dashboard-link">Dashboard</a>
    <a href="admin_home.php" class="user-details-link">Weavers Details</a>
    <a href="admin_feedback.php" class="admin_feedback.php">feedback</a>
    <a href="admin_process_loan.php" class="rating-link">weavers loan request</a>
    <a href="admin_report.php" class="rating-link">Report</a>
    <a href="#" class="logout">Logout</a>
  </div>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <div class="dashboard-stats">
            <div class="user-box">
                <h3>No of Weavers</h3>
                <p><?php echo $userCount; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
