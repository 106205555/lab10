<!DOCTYPE html>

<html>
    <head>
        <title>Profile</title>
    </head>

    <body>
        <main>
            <?php
            session_start();
            require_once("settings.php");

            if (!isset($_SESSION['username'])) {
                header("Location: login.html");
                exit();
            } else {
                $query = "SELECT * FROM user WHERE username = '".$_SESSION['username']."'";
                $result = mysqli_query($conn, $query);
                $profile = mysqli_fetch_assoc($result);
            }
            ?>

            <h1>Welcome, <?php echo $profile['username']; ?></h1>
            <p>Here is your profile:</p>
            <table border='1' cellpadding='5'>
                <tr>
                    <th>Username</th>
                    <td><?php echo $profile['username']; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>
                        <?php echo $profile['email']; ?>
                        <a href="edit_profile.php">
                            <button>Edit</button>
                        </a>
                    </td>
                </tr>
            </table>
        </main>
    </body>
</html>
