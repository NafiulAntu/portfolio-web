<?php
// biodata_update.php - Update biodata
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$stmt = $pdo->prepare('SELECT * FROM biodata WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$biodata = $stmt->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE biodata SET name=?, age=?, height=?, occupation=?, location=?, degree=?, institution=?, year=?, father=?, mother=?, siblings=?, hobbies=?, email=?, phone=? WHERE user_id=?');
    $stmt->execute([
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
        $_POST['phone'],
        $_SESSION['user_id']
    ]);
    header('Location: biodata_read.php');
    exit();
}
?>
<!-- Simple update form -->
<form method="post">
    <input type="text" name="name" value="<?php echo htmlspecialchars($biodata['name'] ?? ''); ?>" required placeholder="Full Name"><br>
    <input type="number" name="age" value="<?php echo htmlspecialchars($biodata['age'] ?? ''); ?>" required placeholder="Age"><br>
    <input type="text" name="height" value="<?php echo htmlspecialchars($biodata['height'] ?? ''); ?>" required placeholder="Height"><br>
    <input type="text" name="occupation" value="<?php echo htmlspecialchars($biodata['occupation'] ?? ''); ?>" required placeholder="Occupation"><br>
    <input type="text" name="location" value="<?php echo htmlspecialchars($biodata['location'] ?? ''); ?>" required placeholder="Location"><br>
    <input type="text" name="degree" value="<?php echo htmlspecialchars($biodata['degree'] ?? ''); ?>" required placeholder="Degree"><br>
    <input type="text" name="institution" value="<?php echo htmlspecialchars($biodata['institution'] ?? ''); ?>" required placeholder="Institution"><br>
    <input type="number" name="year" value="<?php echo htmlspecialchars($biodata['year'] ?? ''); ?>" required placeholder="Year of Graduation"><br>
    <input type="text" name="father" value="<?php echo htmlspecialchars($biodata['father'] ?? ''); ?>" required placeholder="Father's Name & Occupation"><br>
    <input type="text" name="mother" value="<?php echo htmlspecialchars($biodata['mother'] ?? ''); ?>" required placeholder="Mother's Name & Occupation"><br>
    <input type="text" name="siblings" value="<?php echo htmlspecialchars($biodata['siblings'] ?? ''); ?>" placeholder="Siblings"><br>
    <textarea name="hobbies" rows="4" placeholder="Hobbies & Interests"><?php echo htmlspecialchars($biodata['hobbies'] ?? ''); ?></textarea><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($biodata['email'] ?? ''); ?>" required placeholder="Email"><br>
    <input type="tel" name="phone" value="<?php echo htmlspecialchars($biodata['phone'] ?? ''); ?>" required placeholder="Phone"><br>
    <button type="submit">Update</button>
</form>