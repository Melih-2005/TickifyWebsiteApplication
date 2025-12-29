<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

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
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Provider.css">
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
                    <tbody>
                        <?php foreach ($sales_data as $item): 
                            $total = $item['event']['total_tickets'];
                            $sold = $item['event']['tickets_sold'];
                            $available = $item['event']['tickets_available'];
                            $revoked = $item['event']['tickets_revoked'];
                            $invalidated = $item['event']['tickets_invalidated'];
                            $revoked_invalidated = $revoked + $invalidated;
                            $revenue = $item['event']['total_revenue'];
                            $sold_percent = $total > 0 ? ($sold / $total) * 100 : 0;
                            $available_percent = $total > 0 ? ($available / $total) * 100 : 0;
                            $revoked_invalidated_percent = $total > 0 ? ($revoked_invalidated / $total) * 100 : 0;
                            $event_date = strtotime($item['event']['event_date']);
                            $is_upcoming = $event_date > strtotime('now');
                            $row_class = $is_upcoming ? 'event-upcoming' : 'event-previous';
                        ?>
                            <tr>
                                <td style="color: <?php echo $is_upcoming ? '#00e5ff' : '#c0826e'; ?>; font-weight: 600;"><?php echo htmlspecialchars($item['event']['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($total); ?></td>
                                <td>
                                    <div class="sales-status">
                                        <div class="pie-chart" style="--sold-percent: <?php echo $sold_percent; ?>%; --available-percent: <?php echo $available_percent; ?>%; --revoked-invalidated-percent: <?php echo $revoked_invalidated_percent; ?>%;">
                                        </div>
                                        <div class="sales-text">
                                            <span class="sold"><?php echo htmlspecialchars($sold); ?> Sold</span>
                                            <span class="available"><?php echo htmlspecialchars($available); ?> Available</span>
                                            <span class="revoked-invalidated"><?php echo htmlspecialchars($revoked_invalidated); ?> Revoked/Invalid</span>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align: center; font-weight: 600; color: #2ecc71;">
                                    €<?php echo number_format($revenue, 2); ?>
                                </td>
                                <td style="text-align: center; cursor: pointer;" class="toggle-details">
                                    <span class="arrow">▼</span>
                                </td>
                            </tr>
                            <tr class="details-row" style="display: none;">
                                <td colspan="4">
                                    <div class="expanded-details">
                                        <h3>Ticket Types for <?php echo htmlspecialchars($item['event']['event_name']); ?></h3>
                                        <?php if (empty($item['ticket_types'])): ?>
                                            <p style="text-align: center; color: #999;">No ticket types found for this event.</p>
                                        <?php else: ?>
                                            <table class="detail-table">
                                                <thead>
                                                    <tr>
                                                        <th>Ticket Type</th>
                                                        <th>Price</th>
                                                        <th>Total Available</th>
                                                        <th>Sold</th>
                                                        <th>Remaining</th>
                                                        <th>Revoked</th>
                                                        <th>Invalidated</th>
                                                        <th>Revenue</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($item['ticket_types'] as $type): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($type['ticket_type_name']); ?></td>
                                                            <td>€<?php echo number_format($type['price'], 2); ?></td>
                                                            <td><?php echo htmlspecialchars($type['amount_of_tickets']); ?></td>
                                                            <td><?php echo htmlspecialchars($type['sold']); ?></td>
                                                            <td><?php echo htmlspecialchars($type['available']); ?></td>
                                                            <td><?php echo htmlspecialchars($type['revoked']); ?></td>
                                                            <td><?php echo htmlspecialchars($type['invalidated']); ?></td>
                                                            <td style="font-weight: 600; color: #2ecc71;">€<?php echo number_format($type['revenue'], 2); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php endif; ?>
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
        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>

</html>
