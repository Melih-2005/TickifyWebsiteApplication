<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us - Tickify</title>
    <link rel="stylesheet" href="/styles/aboutUs.css">
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>About us</h1>
            <p>text tetx text text text text tetx text text text text tetx text text text text tetx text text text</p>
        </div>

        <!-- Mission -->
        <div class="mission">
            <h2>Our Mission</h2>
            <p>text tetx text text text text tetx text text text text tetx text text text text tetx text text text</p>
        </div>

        <!-- Team -->
        <div class="team-section">
            <h2>Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <h3>Magnus</h3>
                    <p>Role</p>
                </div>
                <div class="team-member">
                    <h3>Melih</h3>
                    <p>Role</p>
                </div>
                <div class="team-member">
                    <h3>Jannik</h3>
                    <p>Role</p>
                </div>
            </div>
        </div>

    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>