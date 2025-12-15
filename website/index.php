<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickify - Your Events, Your Tickets</title>
    <link rel="stylesheet" href="styles/home.css">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <?php
    // Check if a user is logged in by looking for the email
    if (isset($_SESSION['email'])) {
        // YES, a user is logged in.
        // Welcome them by name.
        echo "<div 
            style='text-align: center; background: rgba(0, 73, 255, 0.27);
                border-radius: 16px;
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(11.6px);
                -webkit-backdrop-filter: blur(11.6px);
                border: 1px solid rgba(0, 73, 255, 1);
                width: 30vw;
                margin-left: 35vw;
                margin-right: 35vw;
                padding: 10px;
            '>
        ";
        if ($_SESSION['sex'] == "male") {
            echo "<h1>Welcome, Mr. " . htmlspecialchars($_SESSION['last_name']) . "!</h1>";
        } else if ($_SESSION['sex'] == 'female') {
            echo "<h1>Welcome, Ms. " . htmlspecialchars($_SESSION['last_name']) . "!</h1>";
        } else {
            echo "<h1>Welcome, " . htmlspecialchars($_SESSION['first_name']) . "!</h1>";
        }
        echo "<p>This is your personal dashboard.</p>";
        echo '<a href="/includes/logout.php">Logout</a>'; // Provide a logout link
        echo "</div>";
    } else {
        // NO, no user is logged in.
        // Show them a generic message or a login prompt.
        echo "<div style='text-align: center;'>";
        echo "<h1>Welcome, Guest!</h1>";
        echo "<p>Please ";
        echo "<a href='/pages/sign_in.php'>log in</a>";
        echo " to see your dashboard.</p>";
        echo "</div>";
    }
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
                <p>Mo hat PR1 nicht bestanden</p>
            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer>
        <a href="#social">Social</a>
        <a href="#privacy">Privacy Policies</a>
        <a href="#terms">Terms & Conditions</a>
        <a href="#imprint">Imprint</a>
    </footer>

</body>

</html>