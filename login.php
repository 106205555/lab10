<!DOCTYPE html>

<html>
    <head>
        <title>Login</title>
    </head>

    <body>
        <?php
        session_start();
        require_once("settings.php");

        if($_SERVER["REQUEST_METHOD"] == "POST") {
            // Get user input
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            // Simple query to check credentials
            $query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);

            if ($user) {
            $_SESSION['username'] = $user['username'];
            header("Location: profile.php");
            exit();
            } else {
            echo "<p>❌ Incorrect username or password.</p>";
            echo "<a href='login.html'>Return</a>";
            }
        } else {
            header("Location: login.html");
        }
        ?>
    </body>
</html>
