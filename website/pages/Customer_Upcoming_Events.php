<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'customer') {
    header("Location: /pages/sign_in.php");
    exit();
}

$error = '';
$tickets = [];

// Connect to database and fetch upcoming events with tickets
try {
    $pdo = connect_db();

    // Query for tickets bought by the customer for upcoming events
    $stmt = $pdo->prepare("
        SELECT
            t.ticket_id,
            e.event_name,
            e.event_date,
            e.event_location,
            tt.ticket_type_name,
            tt.price,
            o.order_date
        FROM ticket t
        JOIN order_ticket ot ON t.ticket_id = ot.ticket_id
        JOIN orders o ON ot.order_id = o.order_id
        JOIN event e ON t.event_id = e.event_id
        JOIN ticket_type tt ON t.ticket_type_id = tt.ticket_type_id
        WHERE o.buyer_id = :user_id
          AND o.status = 'paid'
          AND e.event_date >= CURRENT_DATE
        ORDER BY e.event_date ASC
    ");

    $stmt->execute(['user_id' => $_SESSION['user_id']]);

    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Don't expose database errors to users in production
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load upcoming events';
}
?>
<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upcoming Events</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Customer.css">
</head>

<body>
    <?php include_once '../includes/Customer_header.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/Customer_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Upcoming Events</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <?php if (empty($tickets)): ?>
                <p style="text-align: center; color: #ffffff;">No upcoming events with tickets found.</p>
            <?php else: ?>
                <table class="details-table">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Event Date</th>
                            <th>Location</th>
                            <th>Ticket Type</th>
                            <th>Price</th>
                            <th>Purchase Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ticket['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['event_date']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['event_location']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['ticket_type_name']); ?></td>
                                <td>€<?php echo htmlspecialchars($ticket['price']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['order_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>

</html>