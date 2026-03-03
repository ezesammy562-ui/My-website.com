<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    $time = date("Y-m-d H:i:s");

    $entry = "Time: $time\nName: $name\nEmail: $email\nMessage:\n$message\n----------------------\n";

    file_put_contents("messages.txt", $entry, FILE_APPEND | LOCK_EX);

    echo "<h2>Message saved successfully!</h2>";
    echo "<a href='index.php'>Go Back</a>";
}
?>
