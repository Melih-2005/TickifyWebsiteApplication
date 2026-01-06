<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once '../includes/config.php';
$db = connect_db();

function format_host_label($company_name, $first_name, $last_name)
{
    $company_name = trim((string)$company_name);
    $first_name = trim((string)$first_name);
    $last_name = trim((string)$last_name);

    $last_initial = $last_name !== '' ? mb_substr($last_name, 0, 1, 'UTF-8') . '.' : '';
    $person_label = trim($first_name . ' ' . $last_initial);

    if ($company_name !== '' && $person_label !== '') {
        return $company_name . ' (' . $person_label . ')';
    }
    if ($company_name !== '') {
        return $company_name;
    }
    if ($person_label !== '') {
        return $person_label;
    }
    return 'Host TBA';
}

$event_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = null;
$ticket_types = [];
$error = '';

if (!$event_id) {
    $error = 'Invalid event.';
} else {
    try {
        $stmt = $db->prepare("
            SELECT
                e.event_id,
                e.event_name,
                e.event_date,
                e.event_start_time,
                e.event_location_name,
                e.event_country,
                e.event_city,
                e.event_postalcode,
                e.event_street_name,
                e.event_street_number,
                e.event_description,
                e.total_tickets,
                e.event_image,
                ec.category_name,
                ua.first_name,
                ua.last_name,
                ua.company_name,
                MIN(tt.price) AS minimum_price,
                COUNT(CASE WHEN t.status = 'not sold' THEN 1 END) AS available_tickets
            FROM event e
            JOIN event_category ec ON e.category_id = ec.category_id
            JOIN user_account ua ON e.host_id = ua.user_id
            LEFT JOIN ticket t ON t.event_id = e.event_id
            LEFT JOIN ticket_type tt ON tt.ticket_type_id = t.ticket_type_id
            WHERE e.event_id = :event_id
            AND e.event_status = 'approved'
            GROUP BY e.event_id, ec.category_name, ua.first_name, ua.last_name, ua.company_name
        ");
        $stmt->execute(['event_id' => $event_id]);
        $event = $stmt->fetch();

        if (!$event) {
            $error = 'Event not found.';
        } else {
            $ticket_stmt = $db->prepare("
                SELECT
                    tt.ticket_type_id,
                    tt.ticket_type_name,
                    tt.price,
                    tt.amount_of_tickets,
                    COUNT(CASE WHEN t.status = 'not sold' THEN 1 END) AS available_tickets
                FROM ticket_type tt
                LEFT JOIN ticket t
                    ON t.ticket_type_id = tt.ticket_type_id
                    AND t.status = 'not sold'
                WHERE tt.event_id = :event_id
                GROUP BY tt.ticket_type_id, tt.ticket_type_name, tt.price, tt.amount_of_tickets
                ORDER BY tt.price ASC
            ");
            $ticket_stmt->execute(['event_id' => $event_id]);
            $ticket_types = $ticket_stmt->fetchAll();
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        $error = 'Unable to load event details.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Details</title>
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/footer.css">
    <link rel="stylesheet" href="../styles/Event_Details.css">
</head>

<body>
    <?php include_once '../includes/General_header.php'; ?>

    <main class="event-details-page">
        <div class="event-details-container">
            <a class="back-link" href="/pages/search-test.php">Back to events</a>

            <?php if ($error): ?>
                <div class="event-error">
                    <h1>Event details</h1>
                    <p><?= htmlspecialchars($error) ?></p>
                </div>
            <?php else: ?>
                <?php
                $raw_image = $event['event_image'] ? ltrim($event['event_image'], '/') : '';
                $image_path = $raw_image ? '../' . htmlspecialchars($raw_image) : '../Images/Profile_picture_space_holder.png';
                if ($raw_image) {
                    $image_file = __DIR__ . '/../' . $raw_image;
                    if (!file_exists($image_file)) {
                        $image_path = '../Images/Profile_picture_space_holder.png';
                    }
                }

                $date_label = $event['event_date'] ? date('d.m.Y', strtotime($event['event_date'])) : 'Date TBA';
                $time_label = $event['event_start_time'] ? substr($event['event_start_time'], 0, 5) : 'Time TBA';
                $host_name = format_host_label(
                    $event['company_name'] ?? '',
                    $event['first_name'] ?? '',
                    $event['last_name'] ?? ''
                );

                $location_parts = [];
                if (!empty($event['event_city'])) {
                    $location_parts[] = $event['event_city'];
                }
                if (!empty($event['event_country'])) {
                    $location_parts[] = $event['event_country'];
                }
                $city_country = $location_parts ? implode(', ', $location_parts) : 'Location TBA';
                ?>

                <section class="event-hero">
                    <div class="event-hero-image">
                        <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($event['event_name']) ?>">
                    </div>
                    <div class="event-hero-content">
                        <span class="event-category"><?= htmlspecialchars($event['category_name']) ?></span>
                        <h1><?= htmlspecialchars($event['event_name']) ?></h1>
                        <p class="event-location-name"><?= htmlspecialchars($event['event_location_name']) ?></p>

                        <div class="event-meta">
                            <div class="meta-item">
                                <span class="meta-label">Date</span>
                                <span><?= htmlspecialchars($date_label) ?></span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Time</span>
                                <span><?= htmlspecialchars($time_label) ?></span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">City</span>
                                <span><?= htmlspecialchars($city_country) ?></span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Host</span>
                                <span><?= htmlspecialchars($host_name) ?></span>
                            </div>
                        </div>

                        <div class="event-stats">
                            <div class="stat-card">
                                <span class="stat-label">Tickets available</span>
                                <span class="stat-value"><?= (int)$event['available_tickets'] ?></span>
                            </div>
                            <div class="stat-card">
                                <span class="stat-label">Total tickets</span>
                                <span class="stat-value"><?= (int)$event['total_tickets'] ?></span>
                            </div>
                            <div class="stat-card">
                                <span class="stat-label">Starting price</span>
                                <span class="stat-value">
                                    <?= $event['minimum_price'] !== null ? 'EUR ' . number_format($event['minimum_price'], 2) : 'Price TBA' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="event-details-grid">
                    <div class="event-panel event-description">
                        <h2>About this event</h2>
                        <p><?= nl2br(htmlspecialchars($event['event_description'])) ?></p>
                    </div>

                    <div class="event-panel event-info">
                        <h2>Event details</h2>
                        <ul class="event-info-list">
                            <li>
                                <span class="info-label">Venue</span>
                                <span><?= htmlspecialchars($event['event_location_name']) ?></span>
                            </li>
                            <li>
                                <span class="info-label">Address</span>
                                <span><?= htmlspecialchars(trim($event['event_street_name'] . ' ' . $event['event_street_number'])) ?></span>
                            </li>
                            <li>
                                <span class="info-label">Postal code</span>
                                <span><?= htmlspecialchars($event['event_postalcode']) ?></span>
                            </li>
                            <li>
                                <span class="info-label">City</span>
                                <span><?= htmlspecialchars($event['event_city']) ?></span>
                            </li>
                            <li>
                                <span class="info-label">Country</span>
                                <span><?= htmlspecialchars($event['event_country']) ?></span>
                            </li>
                            <li>
                                <span class="info-label">Category</span>
                                <span><?= htmlspecialchars($event['category_name']) ?></span>
                            </li>
                        </ul>
                    </div>

                    <div class="event-panel event-tickets">
                        <h2>Tickets</h2>
                        <?php if (empty($ticket_types)): ?>
                            <p class="muted">No ticket types available yet.</p>
                        <?php else: ?>
                            <div class="ticket-types">
                                <?php foreach ($ticket_types as $ticket): ?>
                                    <div class="ticket-type">
                                        <div class="ticket-type-header">
                                            <span class="ticket-type-name"><?= htmlspecialchars($ticket['ticket_type_name']) ?></span>
                                            <span class="ticket-type-price">EUR <?= number_format($ticket['price'], 2) ?></span>
                                        </div>
                                        <div class="ticket-type-meta">
                                            <span>Available: <?= (int)$ticket['available_tickets'] ?></span>
                                            <span>Total: <?= (int)$ticket['amount_of_tickets'] ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </main>

    <?php include_once '../includes/footer.php'; ?>
</body>

</html>
