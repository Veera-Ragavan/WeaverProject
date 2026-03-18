<?php
$errors = array();
if (isset($_POST['Name']) && isset($_POST['Email']) && isset($_POST['password']) && isset($_POST['Confirm_password'])) {
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $password = $_POST['password'];
    $Confirm_password = $_POST['Confirm_password'];

    if (!empty($Name) && !empty($Email) && !empty($password) && !empty($Confirm_password)) {
        $host = "localhost";
        $dbusername = "root";
        $dbpassword = "";
        $dbname = "weaveradmin";

        // Create Connection
        $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

        if (mysqli_connect_error()) {
            die("Connect error (" . mysqli_connect_errno() . ")" . mysqli_connect_error());
        } else {
            $SELECT = "SELECT * FROM admin_reg WHERE Email = ? LIMIT 1";
            $INSERT = "INSERT INTO admin_reg (Name, Email, password, Confirm_password) VALUES (?, ?, ?, ?)";

            // Prepare Statement
            $stmt = $conn->prepare($SELECT);
            $stmt->bind_param("s", $Email);
            $stmt->execute();
            $stmt->store_result();
            $rnum = $stmt->num_rows;

        
            if ($rnum == 0) {
                $stmt->close();

                
                $password_hashed = password_hash($password, PASSWORD_DEFAULT);
                $confirm_password_hashed = password_hash($Confirm_password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare($INSERT);
                $stmt->bind_param("ssss", $Name, $Email, $password_hashed, $confirm_password_hashed);
                $stmt->execute();
                echo "New Record Inserted Successfully";
                header("Location:login.php");
                exit();
            } else {
                $errors[] = "This Email Address Already Exists. Try a different one.";
            }
            $stmt->close();
            $conn->close();
        }
    } else {
        $errors[] = "All Fields Are Required";
    }
} else {
    $errors[] = "One or more fields are missing.";
}

// Display errors
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
}
?>