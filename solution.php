<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="society.css">
    <style>
        body{
            background-color: gainsboro;
        }
        .post{
            height:33px;
            position: relative;
            top: 25px;
            right:290px;
            background-color: #20948B;
        
        }
        .post:hover{
            background-color: #6AB187;
        }

        .edit{
            height:33px;
            width: 100px;
            position: relative;
            bottom: 11px;
            left: 10px;
            background-color: #89ABE3;
        }
        .edit:hover{
            background-color: #EA738D;
        }

        .delete{
           position: relative;
           bottom: 30px;
           left: 500px;
        }
        
        .delete:hover{
            background-color: #FA6775;
        }
        p{
            padding: 10px 20px;
        }
       .pomsg{
        margin-left: 50px;
       }
        .msg1{
            margin-left: 20px;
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
            <li><a href="society_query.php">queries</a></li>
            <li><a href="solution.php">Query-solutions</a></li>
            <li><a href="com-log.php">logout</a></li>
        </ul>
    </div>
    </div><br><br>
    <h1 align="center">Solutions</h1><br>
    <div class="contain" align="center">
        <div class="message-box">
            <form action="admin_post_message.php" method="post">
                <textarea name="message" rows="2" cols="60" class="pomsg"></textarea>
                <input type="submit" class="post" value="Post Message">
            </form>
        </div>
    </div><br><br>
<div class="message-container">
    <?php
    $messages = file('messages.txt', FILE_IGNORE_NEW_LINES);
    foreach ($messages as $message_id => $message) {
        echo '<div class="message-box">';
        echo '<p>' . $message . '</p>';
        // Delete Form
        echo '<form action="delete_message.php" method="post">';
        echo '<input type="hidden" name="message_id" value="' . $message_id . '">';
        echo'<button class="delete" name="delete_message"><i class="fas fa-trash"></i></button>'; 
        echo '</form>';
        echo '</div>';
    }
    ?>
</div>
</body>
</html>