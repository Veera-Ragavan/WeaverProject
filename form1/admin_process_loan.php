<?php
include 'config.php';

$conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loanId = $_POST['loan_id'];
    $action = $_POST['action'];

    $loanDetailsQuery = mysqli_query($conn, "SELECT * FROM `loan_request` WHERE id = '$loanId'");

    // Check if the query was successful
    if ($loanDetailsQuery) {
        $loanDetails = mysqli_fetch_assoc($loanDetailsQuery);

        if ($action === 'approve') {
            // Insert the loan request into the approved loans table
            $insertApprovedSql = "INSERT INTO approved_loans (user_id, employee_name, loan_amount,total_amount, reason) 
                                 VALUES ('{$loanDetails['user_id']}', '{$loanDetails['employee_name']}', 
                                         '{$loanDetails['loan_amount']}', '{$loanDetails['loan_amount']}', '{$loanDetails['reason']}')";
            $conn->query($insertApprovedSql);
        } elseif ($action === 'reject') {
            // Insert the loan request into the rejected loans table
            $insertRejectedSql = "INSERT INTO rejected_loans (user_id, employee_name, loan_amount, reason) 
                                 VALUES ('{$loanDetails['user_id']}', '{$loanDetails['employee_name']}', 
                                         '{$loanDetails['loan_amount']}', '{$loanDetails['reason']}')";
            $conn->query($insertRejectedSql);
        }

        // Update loan request status in the main table
        $updateSql = "UPDATE `loan_request` SET admin_response = '$action' WHERE id = '$loanId'";
        $conn->query($updateSql);

        // Notify the user about the loan status
        $notificationSql = "INSERT INTO user_notifications (user_id, message) 
                            VALUES ('{$loanDetails['user_id']}', 'Notification :  Your loan request has been $action by the admin.')";
        $conn->query($notificationSql);

        echo "Loan request $action successfully.";
    } else {
        echo "Error fetching loan details: " . mysqli_error($conn);
    }
}

// Fetch pending loan requests
$pendingRequestsQuery = mysqli_query($conn, "SELECT * FROM `loan_request` WHERE admin_response IS NULL");

// Check if the query was successful
if (!$pendingRequestsQuery) {
    echo "Error fetching pending loan request: " . mysqli_error($conn);
}

mysqli_close($conn);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        *{
            padding: 0px;
            margin: 0px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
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
    button{
        height: 30px;
        width: 100px;
        background-color: black;
        color: white;
    }
    </style>
</head>

<body>
<div class="navbar">
    <h3>Admin Panel</h3><br><br>
    <a href="admin_home.php" class="user-details-link">Weavers Details</a>
    <a href="admin_feedback.php" class="rating-link">FeedBack</a>
    <a href="admin_process_loan.php" class="rating-link">Weavers Loan Request</a>
    <a href="admin_report.php" class="rating-link">Report</a>
    <a href="admin_login.php" class="logout">Logout</a>
  </div><br><br>
<h2>Pending Loan Requests</h2>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>Employee Name</th>
                <th>Loan Amount</th>
                <th>Reason</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($pendingRequestsQuery)) : ?>
                
                <tr>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo $row['employee_name']; ?></td>
                    <td><?php echo $row['loan_amount']; ?></td>
                    <td><?php echo $row['reason']; ?></td>
                    <td class="action-buttons">
                        <form method="post" action="admin_process_loan.php">
                            <input type="hidden" name="loan_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="action" value="approve">Approve</button>
                            <button type="submit" name="action" value="reject">Reject</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h2>Approved Loan Requests</h2>
<table>
    <thead>
        <tr>
            <th>User ID</th>
            <th>Employee Name</th>
            <th>Loan Amount</th>
            <th>Balance Loan Amount</th>
            <th>Reason</th>
            <th>Response Timestamp</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Ensure there is an active connection
        $conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
        if ($conn) {
            // Replace the following line with the correct variable or query for approved loan requests
            $approvedRequestsQuery = mysqli_query($conn, "SELECT * FROM `approved_loans`");

            // Check if the query was successful
            if ($approvedRequestsQuery) {
                // Check if there are rows in the result set
                if (mysqli_num_rows($approvedRequestsQuery) > 0) {
                    while ($row = mysqli_fetch_assoc($approvedRequestsQuery)) :
        ?>
                        <tr>
                            <td><?php echo $row['user_id']; ?></td>
                            <td><?php echo $row['employee_name']; ?></td>
                            <td><?php echo $row['loan_amount']; ?></td>
                            <td><?php echo $row['total_amount']; ?></td>
                            <td><?php echo $row['reason']; ?></td>
                            <td><?php echo $row['response_timestamp']; ?></td>
                        </tr>
        <?php
                    endwhile;
                } else {
                    echo "<tr><td colspan='5'>No approved loan requests found.</td></tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Error in approved loan query: " . mysqli_error($conn) . "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Connection failed: " . mysqli_connect_error() . "</td></tr>";
        }
        ?>
    </tbody>
</table>
    </body>
    </html>


