<?php
// biodata_delete.php - Delete biodata
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM biodata WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    header('Location: biodata_read.php');
    exit();
}
?>
<form method="post">
    <p>Are you sure you want to delete your biodata?</p>
    <button type="submit">Yes, Delete</button>
</form>