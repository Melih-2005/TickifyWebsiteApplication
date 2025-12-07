<?php
$pageTitle = "Tickify - Your Events, Your Tickets";
$additionalCss = "home.css";
include 'includes/header.php';
?>


    <div class="container">

        <!-- Search Bar PHP müsst ihr machen kein bock -->
        <div class="search-box">
            <input type="text" placeholder="Search for Events...">
            <button>Search</button>
        </div>

        <!-- Highlights -->
        <h2 class="title">Highlights</h2>
        <div class="event-grid">

            <!-- Müssen aus der DB gezogen werden also die Bilder und infos für das event -->

            <!-- Event 1 -->
            <div class="event-card">
                <div class="event-image">🎵</div>
                <div class="event-info">
                    <h3>Summer Festival 2025</h3>
                    <p>15. Juli 2025</p>
                    <p class="location">Berlin, Open Air Arena</p>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="event-card">
                <div class="event-image">🎸</div>
                <div class="event-info">
                    <h3>Rock Konzert Live</h3>
                    <p>22. August 2025</p>
                    <p class="location">Hamburg, Stadtpark</p>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="event-card">
                <div class="event-image">🎭</div>
                <div class="event-info">
                    <h3>Theater Night</h3>
                    <p>5. September 2025</p>
                    <p class="location">München, Staatstheater</p>
                </div>
            </div>

            <!-- Event 4 -->
            <div class="event-card">
                <div class="event-image">🎪</div>
                <div class="event-info">
                    <h3>Comedy Special</h3>
                    <p>12. Oktober 2025</p>
                    <p class="location">Köln, Arena</p>
                </div>
            </div>

        </div>

        <!-- Content Bereich -->
        <div class="content-area">

            <!-- Linke Sidebar -->
            <div class="sidebar">
                <h3>Categories</h3>
            </div>

            <!-- Hauptinhalt -->
            <div class="main-content">
                <h3>Most popular events</h3>
            </div>

            <!-- Rechte Sidebar -->
            <div class="sidebar">
                <h3>News</h3>
                <p>123</p>
            </div>

        </div>

    </div>

<?php include 'includes/footer.php'; ?>