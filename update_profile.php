<?php
session_start();
require_once("settings.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input
    $email = trim($_POST['email']);

    // Simple query to update credentials
    $query = "UPDATE user SET email = '$email' WHERE username = '".$_SESSION['username']."'";
    $result = mysqli_query($conn, $query);

    header("Location: profile.php");

} else {
    header("Location: profile.php");
}
?>
