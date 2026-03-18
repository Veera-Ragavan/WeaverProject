<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_message'])) {
    $message_id = $_POST['message_id'];

    $messages = file('messages.txt', FILE_IGNORE_NEW_LINES);
    unset($messages[$message_id]);
    file_put_contents('messages.txt', implode("\n", $messages));
    header("Location: solution.php"); // Redirect back to admin page after deleting
}
?>
