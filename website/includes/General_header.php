<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Header for non-logged-in users -->
<header>
    <div class="header-div">
        <link rel="stylesheet" href="/styles/header.css">
        <div class="header-content">
            <div class="logo">Tickify</div>
            <nav>
                <a href="/">Home</a>
                <a href="/pages/aboutUs.php">About Us</a>
                <a href="/pages/contact.php">Contact Us</a>
            </nav>
            <div class="header-icons">
                <?php
                if (isset($_SESSION['email'])) {
                    echo '<div class="icon-btn">';
                    echo '<a href="/pages/personal_information.php">👤</a>';
                    echo '</div>';
                } else {
                    echo '<div class="icon-btn">';
                    echo '<a href="/pages/sign_in.php">👤</a>';
                    echo '</div>';
                }
                ?>
                <div class="icon-btn">
                    <a href="/pages/cart.php">🛒</a>
                </div>
            </div>
        </div>
    </div>
</header>