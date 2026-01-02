<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/includes/config.php';

$highlight_events = [];
$highlight_error = '';

try {
    $db = connect_db();
    $stmt = $db->prepare("
        SELECT
            event_id,
            event_name,
            event_date,
            event_location_name,
            event_city,
            event_image
        FROM event
        WHERE event_status = 'active'
        ORDER BY event_date ASC
        LIMIT 4
    ");
    $stmt->execute();
    $highlight_events = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    $highlight_error = 'Unable to load highlight events.';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickify - Your Events, Your Tickets</title>
    <link rel="stylesheet" href="/styles/home.css">
    <link rel="stylesheet" href="/styles/footer.css">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
</head>

<body>
    <?php include __DIR__ . '/includes/General_header.php'; ?>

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
        <form class="search-box" method="GET" action="/pages/search-test.php">
            <input type="text" name="search_term" placeholder="Search for Events..." aria-label="Search for events">
            <input type="hidden" name="eventDateFilterFrom" value="">
            <input type="hidden" name="eventDateFilterTo" value="">
            <input type="hidden" name="eventCityFilter" value="">
            <input type="hidden" name="eventCountryFilter" value="">
            <input type="hidden" name="eventPriceFilter" value="">
            <button type="submit" name="search">Search</button>
        </form>

        <!-- Highlights -->
        <h2 class="title">Highlights</h2>
        <div class="event-grid">

            <?php if (!empty($highlight_events)): ?>
                <?php foreach ($highlight_events as $event): ?>
                    <?php
                    $raw_image = $event['event_image'] ? ltrim($event['event_image'], '/') : '';
                    $image_path = $raw_image ?: 'Images/Profile_picture_space_holder.png';
                    if ($raw_image) {
                        $image_file = __DIR__ . '/' . $raw_image;
                        if (!file_exists($image_file)) {
                            $image_path = 'Images/Profile_picture_space_holder.png';
                        }
                    }

                    $location_parts = [];
                    if (!empty($event['event_city'])) {
                        $location_parts[] = $event['event_city'];
                    }
                    if (!empty($event['event_location_name'])) {
                        $location_parts[] = $event['event_location_name'];
                    }
                    $location_label = $location_parts ? implode(', ', $location_parts) : 'Location TBA';
                    $date_label = $event['event_date'] ? date('d.m.Y', strtotime($event['event_date'])) : 'Date TBA';
                    ?>
                    <a class="event-card" href="/pages/Event_Details.php?id=<?= (int)$event['event_id'] ?>">
                        <div class="event-image">
                            <img src="/<?= htmlspecialchars($image_path) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>">
                        </div>
                        <div class="event-info">
                            <h3><?= htmlspecialchars($event['event_name']) ?></h3>
                            <p><?= htmlspecialchars($date_label) ?></p>
                            <p class="location"><?= htmlspecialchars($location_label) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="event-empty">
                    <p><?= htmlspecialchars($highlight_error ?: 'No highlight events available yet.') ?></p>
                </div>
            <?php endif; ?>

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

    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
