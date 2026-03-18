<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <link rel="stylesheet" href="society.css">
    <style>
/* styles.css */

.container {
    width: 80%;
    margin: 20px auto;
    text-align: center;
}

h1 {
    color: #333;
}

.message-container {
    margin-top: 20px;
}

.message-box {
    width: 650px;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px;
    margin: 10px 350px;
    display: inline-block;
    display: block;
    
}

.message-box p {
    margin: 0;
    font-size: 20px;
    color: #333;
}
body{
    background-color: #A1D6E2;
}
.title::first-letter{
    color: white;
}
.header{
    height: 100px;
    display: flex;
    flex-direction: row;
    justify-content: space-around;
    padding-top: 50px;
    background-color: #1995AD;
}
.contactus{
    background-color: #F1F1F2;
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
    </div><br><br>
    <div class="content">
        <h1 align="center">Solved Query Information Page</h1>
        <div class="messages">
        <div class="message-container">
    <?php
        $messages = file('messages.txt', FILE_IGNORE_NEW_LINES);
        foreach ($messages as $message) {
            echo '<div class="message-box">';
            echo '<p>' . $message . '</p>';
            echo '</div>';
        }
    ?>
</div>

        </div>
    </div>
</body>
</html>
