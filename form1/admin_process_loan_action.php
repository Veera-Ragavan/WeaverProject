<?php
include 'config.php';

$conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loanId = $_POST['loan_id'];
    $action = $_POST['action'];

    // Update loan request status and admin response
    $updateSql = "UPDATE `loan_requests` SET status = '$action', admin_response = '$action', response_timestamp = CURRENT_TIMESTAMP WHERE id = '$loanId'";
    $conn->query($updateSql);

    // Notify the user about the loan status
    $notificationSql = "INSERT INTO user_notifications (user_id, message) 
                        VALUES ((SELECT user_id FROM loan_requests WHERE id = '$loanId'), 
                                'Your loan request has been $action by the admin.')";
    $conn->query($notificationSql);

    echo "Loan request $action successfully.";
}

mysqli_close($conn);
?>