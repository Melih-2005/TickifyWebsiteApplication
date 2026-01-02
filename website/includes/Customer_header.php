<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['permission_id']) || strtolower((string)$_SESSION['permission_id']) !== 'customer') {
    header('Location: /pages/sign_in.php');
    exit;
}
?>
<!-- Header -->
<header>
    <div class="header-div">
        <link rel="stylesheet" href="/styles/header.css">
        <div class="header-content">
            <div class="logo">Tickify</div>
            <nav>
                <a href="/index.php">Home</a>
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