<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once '../includes/config.php';

// Guard: only providers
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
    header('Location: /pages/sign_in.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Provider.css">
</head>
<body>
    <?php include_once '../includes/Provider_header.php'; ?>

    <div class="main-grid home-no-sidebar">
        <main class="content-area home-content">
            <div class="hero">
                <div class="hero-text">
                    <p class="eyebrow">Welcome back, Provider</p>
                    <h1 class="hero-title">Manage your events effortlessly</h1>
                    <p class="hero-subtitle">Create, monitor, and analyze your events in one place.</p>
                </div>
                <div class="hero-actions">
                    <a class="ghost-btn" href="Provider_Create_Event.php">Create Event</a>
                    <a class="ghost-btn" href="Provider_Upcoming_Events.php">View Upcoming</a>
                </div>
            </div>

            <div class="search-block">
                <input type="text" placeholder="Search across your events, sales, and attendees" aria-label="Search provider data">
                <button type="button" aria-label="Search">
                    🔍
                </button>
            </div>

            <section class="quick-links">
                <a class="quick-card" href="personal_information.php">
                    <span class="card-title">Account</span>
                    <span class="card-desc">Profile and company info</span>
                </a>
                <a class="quick-card" href="Provider_Upcoming_Events.php">
                    <span class="card-title">Events</span>
                    <span class="card-desc">Upcoming & live events</span>
                </a>
                <a class="quick-card" href="Provider_Sales.php">
                    <span class="card-title">Sales</span>
                    <span class="card-desc">Revenue and tickets</span>
                </a>
                <a class="quick-card" href="Provider_Create_Event.php">
                    <span class="card-title">Create</span>
                    <span class="card-desc">Launch a new event</span>
                </a>
            </section>
        </main>

        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>
</html>
