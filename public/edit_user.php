<h2>Edit User</h2>

<form action="../backend/update_user.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $user['_id']; ?>">

    Name:
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

    Email:
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

    <button type="submit">Update</button>

</form>