<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$users = $db->users->find();
?>

<h2>User List</h2>

<?php foreach ($users as $user): ?>
    <p>
        Name: <?php echo $user['name']; ?> |
        Email: <?php echo $user['email']; ?>

        <a href="edit_user.php?id=<?php echo $user['_id']; ?>">Edit</a>
        <a href="../backend/delete_user.php?id=<?php echo $user['_id']; ?>">Delete</a>
    </p>
<?php endforeach; ?>

<a href="dashboard.php">Back</a>