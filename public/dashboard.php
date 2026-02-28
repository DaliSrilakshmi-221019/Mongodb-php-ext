<?php
/*session_start();
require '../config/db.php';

if (!isset($_SESSION['user'])) {

    header("Location:login.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['user']; ?> 🎉</h2>

<a href="users.php">View Users</a>*/
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Welcome <?php echo $_SESSION['user']; ?> 🎉</h2>

<a href="edit_user.php?id=<?php echo $user['_id']; ?>">Edit</a>
<a href="dashboard.php">back to dashboard</a>

</body>
</html>