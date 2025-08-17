<?php
// biodata_create.php - Create new biodata
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO biodata (user_id, name, age, height, occupation, location, degree, institution, year, father, mother, siblings, hobbies, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['name'],
        $_POST['age'],
        $_POST['height'],
        $_POST['occupation'],
        $_POST['location'],
        $_POST['degree'],
        $_POST['institution'],
        $_POST['year'],
        $_POST['father'],
        $_POST['mother'],
        $_POST['siblings'],
        $_POST['hobbies'],
        $_POST['email'],
        $_POST['phone']
    ]);
    header('Location: dashboard.php');
    exit();
}
?>
<!-- You can POST to this script from your HTML form -->