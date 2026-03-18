<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       
    </style>
</head>
<body>
</body>
</html>
<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "weaveradmin";

$conn = new mysqli($servername, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle form submissions for loan status updates
    if (isset($_POST['update_status'])) {
        $loanId = $_POST['loan_id'];
        $newStatus = $_POST['new_status'];

        // Update the loan status in the database
        $updateSql = "UPDATE loan_requests SET status = '$newStatus' WHERE id = $loanId";
        $conn->query($updateSql);
    }
}

// Retrieve loan requests from the database
$sql = "SELECT * FROM loan_requests";
$result = $conn->query($sql);

// Display loan requests in a table with approval/rejection form
echo "<h2>Loan Requests</h2>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Employee Name</th><th>Loan Amount</th><th>Reason</th><th>Status</th><th>Action</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . $row["employee_name"] . "</td>";
    echo "<td>" . $row["loan_amount"] . "</td>";
    echo "<td>" . $row["reason"] . "</td>";
    echo "<td>" . $row["status"] . "</td>";
    echo "<td>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='loan_id' value='" . $row["id"] . "'>";
    echo "<select name='new_status'>
              <option value='approved'>Approved</option>
              <option value='rejected'>Rejected</option>
          </select>";
    echo "<button type='submit' name='update_status'>Update Status</button>";
    echo "</form>";
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

// Close the database connection
$conn->close();
?>
