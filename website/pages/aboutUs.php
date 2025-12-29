<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us - Tickify</title>
    <link rel="stylesheet" href="/styles/aboutUs.css">
    <link rel="stylesheet" href="/styles/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>

    <div class="container">
        <!-- hero -->
        <div class="hero">
            <h1>About us</h1>
            <p>Tickify is a modern ticketing platform built for people who love live experiences. We connect fans, artists, and event organizers through a fast, intuitive, and secure ticketing solution.
                From concerts and festivals to sports, comedy, and cultural events, Tickify brings a wide variety of events together in one easy-to-use platform. Our focus is on simplicity, fairness, and reliability — ensuring a smooth ticket-buying experience from discovery to entry.
                For event organizers, Tickify offers powerful tools for event management, ticket sales, marketing, and analytics — all in one place. For fans, we deliver transparent pricing, secure payments, and dedicated customer support.
                At Tickify, we believe live events create moments that matter. That’s why we work every day to make discovering and attending events easier, smarter, and more enjoyable.</p>
        </div>

        <!-- Mission -->
        <div class="hero">
            <h1>Our Mission</h1>
            <p>At Tickify, our mission is to make live experiences accessible, seamless, and unforgettable. We empower fans to discover events they love and provide organizers with smart, reliable tools to bring their events to life. By combining technology, transparency, and passion for live entertainment, we aim to redefine how tickets are bought, sold, and experienced.</p>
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

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>