<!DOCTYPE html>

<html>
    <head>
        <title>Edit profile</title>
    </head>

    <body>
        <?php
        session_start();

        if (!isset($_SESSION['username'])) {
            header("Location: login.html");
            exit();
        }
        ?>
        <h1>Edit profile</h1>
        <form method="post" action="update_profile.php">
            <label for="email">New email: </label>
            <input type="text" id="email" name="email" required>
            <br><br>
            <input type="submit" value="Confirm change">
        </form>
    </body>
</html>
