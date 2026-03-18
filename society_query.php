<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="society.css">
    <link rel="stylesheet" href="style.css">
    <style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

:root{
   --blue:#2980b9;
   --red:tomato;
   --orange:orange;
   --black:#333;
   --white:#fff;
   --bg-color:#eee;
   --dark-bg:rgba(0,0,0,.7);
   --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
   --border:.1rem solid #999;
}
        h1{
            font-size: 30px;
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
    background-color: rgb(30, 128, 0);
}

.display-product-table table{
   width: 100%;
   text-align: center;
}

.display-product-table table thead th{
   padding:1.5rem;
   font-size: 1.5rem;
   background-color: var(--black);
   color:var(--white);
}

.display-product-table table td{
   padding:1.5rem;
   font-size: 1.5rem;
   color:var(--black);
}

.display-product-table table td:first-child{
   padding:0;
}

.display-product-table table tr:nth-child(even){
   background-color: var(--bg-color);
}

.display-product-table .empty{
   margin-bottom: 2rem;
   text-align: center;
   background-color: var(--bg-color);
   color:var(--black);
   font-size: 2rem;
   padding:1.5rem;
}

.title::first-letter{
    color: white;
}
body{
    background-color: #E7E8D1;
}
.header{
    height: 100px;
    display: flex;
    flex-direction: row;
    justify-content: space-around;
    padding-top: 50px;
    background-color: #B85042;
}
.contactus{
    background-color: #A7BEAE;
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
            <li><a href="society_admin.html">Home</a></li>
            <li><a href="society_query.php">Queries</a></li>
            <li><a href="solution.php">Query-solutions</a></li>
            <li><a href="com-log.php">logout</a></li>
        </ul>
    </div>
    </div><br><br>
<h1 align="center">Queries</h1><br>
<section class="display-product-table">
    <table>
        <thead>
                <th>ID</th>
                <th>Weaver Name</th>
                <th>Company Name</th>
                <th>Queries</th>
            </thead>

<?php
$conn = new mysqli("localhost", "root", "", "weaveradmin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM queries";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["weaver_name"] . "</td>
                <td>" . $row["company_name"] . "</td>
                <td>" . $row["queries"] . "</td>
            </tr>";
    }
    ?>
    <?php
} else {
    echo "No feedback data available.";
}

$conn->close();
?>
</table>
</section>
</body>
</html>