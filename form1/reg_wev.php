<?php
$connection=mysqli_connect("localhost", "root", "", "weaveradmin");

if(isset($_POST['updatebtn'])) {

    $id = $_POST['edit_id'];
    $name = $_POST['fname'];
    $date = $_POST['month'];
    $wages = $_POST['edit_wages'];
    $savings = $_POST['edit_savings'];
    $loaninformation =$_POST['edit_loaninformation'];
    $over_salary = $wages - $savings - $loaninformation ;
    $query1 = mysqli_query($connection,"INSERT INTO salary_details(user_id, name, month, wages, savings, loan_information, current_salary) VALUES('$id', '$name', '$date', '$wages', '$savings', '$loaninformation', '$over_salary')") or die('query failed');
   
    $query = "UPDATE wev_reg SET wages='$wages', savings='$savings', loaninformation='$loaninformation' WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $SESSION['status'] = "Your Data is Updated";
        $SESSION['status_code'] = "Success";
        header('Location:admin_home.php');
    }
    else
    {
        $SESSION['status'] = "Your Data is Not Updated";
        $SESSION['status_code'] = "Error";
        header('Location:admin_home.php');
    }
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $editId = $_POST['edit_id'];
    $editLoanInformation = $_POST['edit_loaninformation'];

    // Connect to the database
    $conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch the current total loan amount for the weaver from the database
    $totalAmountQuery = mysqli_query($conn, "SELECT total_amount FROM approved_loans WHERE user_id = '$editId'");
    if ($totalAmountQuery) {
        $totalAmountData = mysqli_fetch_assoc($totalAmountQuery);
        $totalAmount = $totalAmountData['total_amount'];

        // Convert loan amounts to integer for calculations
        $totalAmount = (int)$totalAmount;
        $editLoanInformation = (int)$editLoanInformation;

        // Calculate the new total loan amount after subtracting the updated loan amount
        $updatedTotalAmount = $totalAmount - $editLoanInformation;

        // Update the total amount in the database
        $updateTotalAmountQuery = "UPDATE approved_loans SET total_amount = '$updatedTotalAmount' WHERE user_id = '$editId'";
        if (mysqli_query($conn, $updateTotalAmountQuery)) {
            // Display a success message
            echo "Total loan amount updated successfully. Updated total amount: $updatedTotalAmount";
        } else {
            echo "Error updating total loan amount: " . mysqli_error($conn);
        }
    } else {
        echo "Error fetching current total loan amount: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
    
        }
        
//delete the row of the table
$connection=mysqli_connect("localhost", "root", "", "weaveradmin");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}




if(isset($_POST['delete_btn']))
{
    $id = $_POST['delete_id'];
    $query = "DELETE FROM wev_reg WHERE id='$id' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['success'] = "Your data is DELETED";
        $_SESSION['success_code'] = "success";
        header('Location:admin_home.php');

    }
    else{
        $_SESSION['status'] = "Your data is NOT DELETED";
        $_SESSION['status_code'] = "Error";
        header('Location:admin_home.php');
    }
}



?>

