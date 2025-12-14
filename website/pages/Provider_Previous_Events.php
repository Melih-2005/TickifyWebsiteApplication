<?php
session_start();

include_once '../includes/config.php';

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
    header("Location: /pages/sign_in.php");
    exit();
}

// Initialize variables
$previous_events = [];
$all_events = [];
$error = '';

// Connect to database and fetch previous events
try {
    $pdo = connect_db();
    
    // DEBUG: First check all events for this provider
    $debug_stmt = $pdo->prepare("
        SELECT 
            event_id,
            event_name,
            event_date,
            event_start_time,
            host_id
        FROM event
        WHERE host_id = :user_id
        ORDER BY event_date DESC
    ");
    $debug_stmt->execute(['user_id' => $_SESSION['user_id']]);
    $all_events = $debug_stmt->fetchAll();
    
    // Fetch all past events created by the logged-in provider
    // Events are considered "previous" if the event date has passed
    // or if the event is today but the start time has passed
    $stmt = $pdo->prepare("
        SELECT 
            e.event_id,
            e.event_name,
            e.event_date,
            e.event_start_time,
            e.event_location_name,
            e.event_city,
            e.event_country,
            e.total_tickets,
            e.event_status,
            c.category_name,
            COUNT(DISTINCT CASE WHEN t.status = 'sold' THEN t.ticket_id END) as tickets_sold,
            COUNT(DISTINCT CASE WHEN t.status = 'not sold' THEN t.ticket_id END) as tickets_available,
            COUNT(DISTINCT CASE WHEN t.status = 'revoked' THEN t.ticket_id END) as tickets_revoked,
            COUNT(DISTINCT CASE WHEN t.status = 'invalidated' THEN t.ticket_id END) as tickets_invalidated
        FROM event e
        LEFT JOIN event_category c ON e.category_id = c.category_id
        LEFT JOIN ticket t ON e.event_id = t.event_id
        WHERE e.host_id = :user_id
        AND (
            e.event_date < CURRENT_DATE
            OR (e.event_date = CURRENT_DATE AND e.event_start_time < CURRENT_TIME)
        )
        GROUP BY e.event_id, e.event_name, e.event_date, e.event_start_time, 
                 e.event_location_name, e.event_city, e.event_country, 
                 e.total_tickets, e.event_status, c.category_name
        ORDER BY e.event_date DESC, e.event_start_time DESC
    ");

    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $previous_events = $stmt->fetchAll();

} catch (PDOException $e) {
    // Don't expose database errors to users in production
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load previous events';
}
?>

<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Provider - Previous Events</title>
    <!-- Link to external CSS file (located in parent directory) -->
    <link rel="stylesheet" href="../styles/Provider_Previous_Events.css">
</head>

<body>
    <?php include_once '../includes/Provider_header.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/Provider_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Previous Events</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Display previous events -->
            <?php if (empty($previous_events)): ?>
                <p style="text-align: center; color: #666; margin: 2vh 0;">
                    No previous events found. Events will appear here after their date has passed.
                </p>
            <?php else: ?>
                <table class="details-table">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Category</th>
                            <th>Tickets Sold</th>
                            <th>Total Tickets</th>
                            <th>Status</th>
                            <th style="width: 50px;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($previous_events as $event): ?>
                            <tr class="event-row">
                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                <td><?php echo date('d.m.Y', strtotime($event['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars($event['event_start_time']); ?></td>
                                <td>
                                    <?php 
                                    echo htmlspecialchars($event['event_location_name']) . ', ' . 
                                         htmlspecialchars($event['event_city']) . ', ' . 
                                         htmlspecialchars($event['event_country']); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($event['category_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['tickets_sold']); ?></td>
                                <td><?php echo htmlspecialchars($event['total_tickets']); ?></td>
                                <td><?php echo htmlspecialchars($event['event_status']); ?></td>
                                <td style="text-align: center; cursor: pointer;" class="toggle-details">
                                    <span class="arrow">▼</span>
                                </td>
                            </tr>
                            <tr class="details-row" style="display: none;">
                                <td colspan="9">
                                    <div class="expanded-details">
                                        <table class="detail-table">
                                            <tr>
                                                <td><strong>Event Name:</strong></td>
                                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Date:</strong></td>
                                                <td><?php echo date('d.m.Y', strtotime($event['event_date'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Time:</strong></td>
                                                <td><?php echo htmlspecialchars($event['event_start_time']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Location:</strong></td>
                                                <td><?php echo htmlspecialchars($event['event_location_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>City:</strong></td>
                                                <td><?php echo htmlspecialchars($event['event_city']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Country:</strong></td>
                                                <td><?php echo htmlspecialchars($event['event_country']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Category:</strong></td>
                                                <td><?php echo htmlspecialchars($event['category_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tickets Sold:</strong></td>
                                                <td><?php echo htmlspecialchars($event['tickets_sold']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tickets Available:</strong></td>
                                                <td><?php echo htmlspecialchars($event['tickets_available']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Revoked Tickets:</strong></td>
                                                <td><?php echo htmlspecialchars($event['tickets_revoked']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Invalidated Tickets:</strong></td>
                                                <td><?php echo htmlspecialchars($event['tickets_invalidated']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Tickets:</strong></td>
                                                <td><?php echo htmlspecialchars($event['total_tickets']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status:</strong></td>
                                                <td><?php echo htmlspecialchars($event['event_status']); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <script src="../javascript/event-toggle.js"></script>
            <?php endif; ?>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/Provider_Footer.php'; ?>
    </div>
</body>

</html>