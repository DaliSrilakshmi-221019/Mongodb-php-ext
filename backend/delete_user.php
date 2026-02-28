<?php
require '../config/db.php';

$id = $_GET['id'];

$db->users->deleteOne([
    '_id' => new MongoDB\BSON\ObjectId($id)
]);

header("Location: ../public/users.php");
exit();