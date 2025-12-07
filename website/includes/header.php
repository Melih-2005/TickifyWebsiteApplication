<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Tickify - Your Events, Your Tickets'; ?></title>
    <link rel="stylesheet" href="styles/header.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/main.css">
    <?php if(isset($additionalCss)): ?>
        <link rel="stylesheet" href="styles/<?php echo $additionalCss; ?>">
    <?php endif; ?>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">Tickify</div>
            <nav>
                <a href="index.php">Home</a>
                <a href="pages/about.php">About Us</a>
                <a href="pages/contact.php">Contact Us</a>
            </nav>
            <div class="header-icons">
                <a href="pages/profile.php" class="icon-btn">👤</a>
                <a href="pages/cart.php" class="icon-btn">🛒</a>
            </div>
        </div>
    </header>