<?php
// biodata_read.php - Read/display biodata
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$stmt = $pdo->prepare('SELECT * FROM biodata WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$biodata = $stmt->fetch();
if ($biodata) {
    foreach ($biodata as $key => $value) {
        echo '<b>' . htmlspecialchars($key) . ':</b> ' . htmlspecialchars($value) . '<br>';
    }
    echo '<a href="biodata_update.php">Edit</a> | <a href="biodata_delete.php">Delete</a>';
} else {
    echo 'No biodata found. <a href="biodata_create.php">Create now</a>';
}
