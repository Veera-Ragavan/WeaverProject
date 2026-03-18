<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_message'])) {
    $message_id = $_POST['message_id'];
    $new_message = $_POST['new_message'];

    $messages = file('messages.txt', FILE_IGNORE_NEW_LINES);
    $messages[$message_id] = $new_message;
    file_put_contents('messages.txt', implode("\n", $messages));
    header("Location: solution.php"); // Redirect back to admin page after editing
}
?>
