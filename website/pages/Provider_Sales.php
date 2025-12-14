<?php
session_start();

include_once '../includes/config.php';

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
    header("Location: /pages/sign_in.php");
    exit();
}

// Initialize variables
$sales_data = [];
$error = '';

// Connect to database and fetch sales data
try {
    $pdo = connect_db();
    
    // Fetch events with their ticket types and availability
    $stmt = $pdo->prepare("
        SELECT 
            e.event_id,
            e.event_name,
            e.event_date,
            e.total_tickets,
            COUNT(DISTINCT CASE WHEN t.status = 'sold' THEN t.ticket_id END) as tickets_sold,
            COUNT(DISTINCT CASE WHEN t.status = 'not sold' THEN t.ticket_id END) as tickets_available,
            COUNT(DISTINCT CASE WHEN t.status = 'revoked' THEN t.ticket_id END) as tickets_revoked,
            COUNT(DISTINCT CASE WHEN t.status = 'invalidated' THEN t.ticket_id END) as tickets_invalidated,
            COALESCE(SUM(CASE WHEN t.status = 'sold' OR t.status = 'revoked' THEN tt.price ELSE 0 END), 0) as total_revenue
        FROM event e
        LEFT JOIN ticket t ON e.event_id = t.event_id
        LEFT JOIN ticket_type tt ON t.ticket_type_id = tt.ticket_type_id
        WHERE e.host_id = :user_id
        GROUP BY e.event_id, e.event_name, e.event_date, e.total_tickets
        ORDER BY e.event_date DESC
    ");

    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $events = $stmt->fetchAll();
    
    // For each event, fetch ticket types
    $ticket_types_stmt = $pdo->prepare("
        SELECT 
            tt.ticket_type_id,
            tt.ticket_type_name,
            tt.price,
            tt.amount_of_tickets,
            COUNT(CASE WHEN t.status = 'sold' THEN 1 END) as sold,
            COUNT(CASE WHEN t.status = 'not sold' THEN 1 END) as available,
            COUNT(CASE WHEN t.status = 'revoked' THEN 1 END) as revoked,
            COUNT(CASE WHEN t.status = 'invalidated' THEN 1 END) as invalidated,
            COALESCE(SUM(CASE WHEN t.status = 'sold' OR t.status = 'revoked' THEN tt.price ELSE 0 END), 0) as revenue
        FROM ticket_type tt
        LEFT JOIN ticket t ON tt.ticket_type_id = t.ticket_type_id
        WHERE tt.event_id = :event_id
        GROUP BY tt.ticket_type_id, tt.ticket_type_name, tt.price, tt.amount_of_tickets
        ORDER BY tt.ticket_type_name
    ");
    
    $sales_data = [];
    foreach ($events as $event) {
        $ticket_types_stmt->execute(['event_id' => $event['event_id']]);
        $ticket_types = $ticket_types_stmt->fetchAll();
        $sales_data[] = [
            'event' => $event,
            'ticket_types' => $ticket_types
        ];
    }

} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load sales data';
}
?>

<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Provider - Sales</title>
    <!-- Link to external CSS file (located in parent directory) -->
    <link rel="stylesheet" href="../styles/Provider_Sales.css">
</head>

<body>
    <?php include_once '../includes/Provider_header.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/Provider_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Sales Overview</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Display sales data -->
            <?php if (empty($sales_data)): ?>
                <p style="text-align: center; color: #666; margin: 2vh 0;">
                    No sales data found. Create events to see sales information here.
                </p>
            <?php else: ?>
                <table class="details-table">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Total Tickets</th>
                            <th>Sales Status</th>
                            <th>Revenue</th>
                            <th>Details</th>
                        </tr>
                    </thead>
            <?php endif; ?>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/Provider_Footer.php'; ?>
    </div>
</body>

</html>
