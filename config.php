<?php

$conn = mysqli_connect('localhost','root','','weaveradmin') or die('connection failed');
if(!$conn) {
    die(mysqli_error($conn));
}

?>