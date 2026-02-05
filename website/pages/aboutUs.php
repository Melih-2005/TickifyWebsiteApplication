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
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>

    <div class="about-page">
        <div class="background-orbs" aria-hidden="true">
            <div class="orb orb-purple"></div>
            <div class="orb orb-cyan"></div>
            <div class="orb orb-blue"></div>
        </div>

        <section class="hero-section">
            <div class="hero-content">
                <div class="badge">
                    <span class="icon">✨</span>
                    <span class="badge-text">Event Booking Made Easy</span>
                </div>
                <h1 class="hero-title">
                    <span>Connecting Dreams</span><br>
                    <span class="hero-gradient">One Ticket at a Time</span>
                </h1>
                <p class="hero-description">
                    Tickify is revolutionizing the event industry by creating a seamless platform where providers share unforgettable experiences and customers discover their next adventure.
                </p>
            </div>
        </section>

        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-glow"></div>
                    <div class="stat-inner">
                        <div class="stat-icon"><span>🎟️</span></div>
                        <div class="stat-number">50K+</div>
                        <p class="stat-label">Events Published</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-glow"></div>
                    <div class="stat-inner">
                        <div class="stat-icon"><span>👥</span></div>
                        <div class="stat-number">2M+</div>
                        <p class="stat-label">Happy Customers</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-glow"></div>
                    <div class="stat-inner">
                        <div class="stat-icon"><span>🛡️</span></div>
                        <div class="stat-number">99.9%</div>
                        <p class="stat-label">Uptime Guarantee</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mission-section">
            <div class="mission-content">
                <div class="mission-label">
                    <span class="icon">❤️</span>
                    <span>OUR MISSION</span>
                </div>
                <h2>Making Every Event Accessible</h2>
                <p>
                    We believe that amazing experiences should be easy to discover and attend. Our platform empowers event providers to reach their audience effortlessly, while giving customers a trusted marketplace to find and book tickets to the events they love. With dedicated admin support, we ensure every transaction is smooth and every problem is solved quickly.
                </p>
            </div>
        </section>

        <section class="roles-section">
            <div class="roles-header">
                <h2>How Tickify Works</h2>
                <p>Three pillars that make our platform exceptional</p>
            </div>
            <div class="roles-grid">
                <div class="role-card role-providers">
                    <div class="role-glow"></div>
                    <div class="role-inner">
                        <div class="role-icon">🎟️</div>
                        <h3>Event Providers</h3>
                        <p>Publish and manage your events with powerful tools. Reach thousands of potential attendees and grow your audience effortlessly.</p>
                        <div class="role-progress"></div>
                    </div>
                </div>
                <div class="role-card role-customers">
                    <div class="role-glow"></div>
                    <div class="role-inner">
                        <div class="role-icon">👥</div>
                        <h3>Customers</h3>
                        <p>Discover amazing events, book tickets instantly, and enjoy seamless entry. Your next unforgettable experience is just a click away.</p>
                        <div class="role-progress"></div>
                    </div>
                </div>
                <div class="role-card role-admin">
                    <div class="role-glow"></div>
                    <div class="role-inner">
                        <div class="role-icon">🛡️</div>
                        <h3>Admin Support</h3>
                        <p>Our dedicated team is always ready to help. Whether it's a technical issue or a question, we're here to ensure everything runs smoothly.</p>
                        <div class="role-progress"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="features-section">
            <div class="features-header">
                <h2>Why Choose Tickify</h2>
                <p>Built with cutting-edge technology and user-first design</p>
            </div>
            <div class="features-grid">
                <div class="feature-card"><div class="feature-icon">⚡</div><h3>Lightning Fast</h3><p>Instant booking and real-time updates.</p></div>
                <div class="feature-card"><div class="feature-icon">🛡️</div><h3>Secure Payments</h3><p>Bank-level security for all transactions.</p></div>
                <div class="feature-card"><div class="feature-icon">❤️</div><h3>24/7 Support</h3><p>Always here when you need us.</p></div>
                <div class="feature-card"><div class="feature-icon">📈</div><h3>Analytics Dashboard</h3><p>Track your event performance.</p></div>
                <div class="feature-card"><div class="feature-icon">👥</div><h3>Community Driven</h3><p>Join millions of event enthusiasts.</p></div>
                <div class="feature-card"><div class="feature-icon">✨</div><h3>Smart Recommendations</h3><p>Discover events you'll love.</p></div>
            </div>
        </section>

        <section class="cta-section">
            <div class="cta-glow" aria-hidden="true"></div>
            <div class="cta-card">
                <h2>Ready to Get Started?</h2>
                <p>Join thousands of event providers and millions of customers who trust Tickify to make their events extraordinary.</p>
                <div class="cta-actions">
                    <a class="btn btn-primary" href="/pages/Provider_Create_Event.php">Start Selling Tickets</a>
                    <a class="btn btn-secondary" href="/pages/search-test.php">Explore Events</a>
                </div>
            </div>
        </section>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>