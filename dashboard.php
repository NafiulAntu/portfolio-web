<?php
// dashboard.php - User dashboard for managing biodata
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require 'db.php';

// Fetch user's biodata
$stmt = $pdo->prepare('SELECT * FROM biodata WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$biodata = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="biodata.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Marriage Biodata Dashboard</h1>
            <nav>
                <a href="biodata.php">Biodata Form</a> | <a href="logout.php">Logout</a>
            </nav>
        </header>
        <section>
            <?php if ($biodata): ?>
                <h2>Your Submitted Biodata</h2>
                <div class="biodata-view">
                    <div class="form-group"><b>Full Name:</b> <?= htmlspecialchars($biodata['name']) ?></div>
                    <div class="form-group"><b>Age:</b> <?= htmlspecialchars($biodata['age']) ?></div>
                    <div class="form-group"><b>Height:</b> <?= htmlspecialchars($biodata['height']) ?></div>
                    <div class="form-group"><b>Occupation:</b> <?= htmlspecialchars($biodata['occupation']) ?></div>
                    <div class="form-group"><b>Location:</b> <?= htmlspecialchars($biodata['location']) ?></div>
                    <div class="form-group"><b>Degree:</b> <?= htmlspecialchars($biodata['degree']) ?></div>
                    <div class="form-group"><b>Institution:</b> <?= htmlspecialchars($biodata['institution']) ?></div>
                    <div class="form-group"><b>Year of Graduation:</b> <?= htmlspecialchars($biodata['year']) ?></div>
                    <div class="form-group"><b>Father's Name & Occupation:</b> <?= htmlspecialchars($biodata['father']) ?></div>
                    <div class="form-group"><b>Mother's Name & Occupation:</b> <?= htmlspecialchars($biodata['mother']) ?></div>
                    <div class="form-group"><b>Siblings:</b> <?= htmlspecialchars($biodata['siblings']) ?></div>
                    <div class="form-group"><b>Hobbies & Interests:</b> <?= nl2br(htmlspecialchars($biodata['hobbies'])) ?></div>
                    <div class="form-group"><b>Email:</b> <?= htmlspecialchars($biodata['email']) ?></div>
                    <div class="form-group"><b>Phone:</b> <?= htmlspecialchars($biodata['phone']) ?></div>
                </div>
                <div class="form-group">
                    <a href="biodata_update.php" class="btn">Edit</a>
                    <a href="biodata_delete.php" class="btn" style="color:red">Delete</a>
                </div>
            <?php else: ?>
                <p>No biodata found. <a href="biodata.php">Create now</a></p>
            <?php endif; ?>
        </section>
    </div>
</body>

</html>