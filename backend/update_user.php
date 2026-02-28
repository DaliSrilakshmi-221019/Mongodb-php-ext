<?php
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

if (!isset($_POST['id'])) {
    die("ID missing");
}

$id = $_POST['id'];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

try {
    $db->users->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($id)],
        ['$set' => [
            'name' => $name,
            'email' => $email
        ]]
    );
} catch (Exception $e) {
    die("Update failed: Invalid ID");
}

header("Location: ../public/users.php");
exit();
?>