<!DOCTYPE html>
<html lang="en">
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marriage Biodata Form</title>
    <link rel="stylesheet" href="biodata.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Marriage Biodata Form</h1>
            <p>Please fill out the details below to create your biodata.</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php">Register</a> | <a href="login.php">Login</a>
            <?php else: ?>
                <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a>
            <?php endif; ?>
        </header>
        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="biodata_create.php" method="post">
                <fieldset class="personal-details">
                    <legend>Personal Details</legend>
                    <div class="form-group">
                        <label for="name">Full Name:</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label for="age">Age:</label>
                        <input type="number" id="age" name="age" min="18" max="100" required placeholder="Enter your age">
                    </div>
                    <div class="form-group">
                        <label for="height">Height:</label>
                        <input type="text" id="height" name="height" placeholder="e.g., 5'10&quot;" required>
                    </div>
                    <div class="form-group">
                        <label for="occupation">Occupation:</label>
                        <input type="text" id="occupation" name="occupation" required placeholder="Enter your occupation">
                    </div>
                    <div class="form-group">
                        <label for="location">Location:</label>
                        <input type="text" id="location" name="location" required placeholder="Enter your city, country">
                    </div>
                </fieldset>

                <fieldset class="education">
                    <legend>Education</legend>
                    <div class="form-group">
                        <label for="degree">Degree:</label>
                        <input type="text" id="degree" name="degree" required placeholder="Enter your degree">
                    </div>
                    <div class="form-group">
                        <label for="institution">Institution:</label>
                        <input type="text" id="institution" name="institution" required placeholder="Enter institution name">
                    </div>
                    <div class="form-group">
                        <label for="year">Year of Graduation:</label>
                        <input type="number" id="year" name="year" min="1960" max="2025" required placeholder="Enter year">
                    </div>
                </fieldset>

                <fieldset class="family">
                    <legend>Family Background</legend>
                    <div class="form-group">
                        <label for="father">Father*Father's Name & Occupation:</label>
                        <input type="text" id="father" name="father" required placeholder="Enter father's name and occupation">
                    </div>
                    <div class="form-group">
                        <label for="mother">Mother's Name & Occupation:</label>
                        <input type="text" id="mother" name="mother" required placeholder="Enter mother's name and occupation">
                    </div>
                    <div class="form-group">
                        <label for="siblings">Siblings:</label>
                        <input type="text" id="siblings" name="siblings" placeholder="e.g., One younger sister">
                    </div>
                </fieldset>

                <fieldset class="hobbies">
                    <legend>Hobbies & Interests</legend>
                    <div class="form-group">
                        <label for="hobbies">Hobbies:</label>
                        <textarea id="hobbies" name="hobbies" rows="4" placeholder="List your hobbies and interests"></textarea>
                    </div>
                </fieldset>

                <fieldset class="contact">
                    <legend>Contact Information</legend>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                    </div>
                </fieldset>

                <div class="form-group">
                    <button type="submit">Submit Biodata</button>
                </div>
            </form>
        <?php else: ?>
            <p style="color:red">You must be logged in to submit your biodata.</p>
        <?php endif; ?>
    </div>
</body>

</html>