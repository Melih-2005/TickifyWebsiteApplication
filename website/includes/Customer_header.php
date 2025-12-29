<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Header -->
<header>
    <div class="header-div">
        <link rel="stylesheet" href="/styles/header.css">
        <div class="header-content">
            <div class="logo">Tickify</div>
            <nav>
                <a href="/pages/index.php">Home</a>
                <a href="/pages/aboutUs.php">About Us</a>
                <a href="/pages/contact.php">Contact Us</a>
            </nav>
            <div class="header-icons">
                <div class="icon-btn">
                    <a href="/pages/personal_information.php">👤</a>
                </div>
                <div class="icon-btn">
                    <a href="/pages/cart.php">🛒</a>
                </div>
            </div>
        </div>
    </div>
</header>