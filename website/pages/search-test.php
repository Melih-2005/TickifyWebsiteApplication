<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include_once '../includes/config.php';
$db_connection = connect_db();

$request = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;

$searchEventName = trim($request['search_term'] ?? '');
$searchEventCity = trim($request['eventCityFilter'] ?? '');
$searchEventDateFrom = $request['eventDateFilterFrom'] ?? '';
$searchEventDateTo = $request['eventDateFilterTo'] ?? '';
$categoryFilter = isset($request['eventCategoryFilter']) && $request['eventCategoryFilter'] !== ''
    ? (int)$request['eventCategoryFilter']
    : null;
$ticketTypeFilter = isset($request['ticketTypeFilter']) && $request['ticketTypeFilter'] !== ''
    ? strtolower(trim($request['ticketTypeFilter']))
    : null;
$includeInactive = isset($request['includeInactive']);
$includeNoTickets = isset($request['includeNoTickets']);

$orderBy = $request['orderBy'] ?? 'e.event_date ASC';
$allowedOrderBy = [
    'e.event_date ASC',
    'e.event_date DESC',
    'minimum_ticket_price ASC',
    'minimum_ticket_price DESC',
    'e.event_name ASC',
];

if (!in_array($orderBy, $allowedOrderBy, true)) {
    $orderBy = 'e.event_date ASC';
}

$statusClause = $includeInactive
    ? "IN ('approved', 'active', 'cancelled', 'deleted')"
    : "IN ('approved', 'active')";

$categoriesStmt = $db_connection->query("SELECT category_id, category_name FROM event_category ORDER BY category_name");
$categories = $categoriesStmt ? $categoriesStmt->fetchAll(PDO::FETCH_ASSOC) : [];

$ticketTypesStmt = $db_connection->query("SELECT DISTINCT ticket_type_name FROM ticket_type ORDER BY ticket_type_name");
$ticketTypes = $ticketTypesStmt ? $ticketTypesStmt->fetchAll(PDO::FETCH_COLUMN) : [];

$sql = "
    SELECT
        e.event_id,
        e.event_name,
        e.event_date,
        e.event_start_time,
        e.event_location_name,
        e.event_country,
        e.event_city,
        e.event_description,
        e.total_tickets,
        e.event_status,
        ec.category_name,
        (
            SELECT MIN(tt2.price)
            FROM ticket t2
            JOIN ticket_type tt2 ON tt2.ticket_type_id = t2.ticket_type_id
            WHERE t2.event_id = e.event_id AND t2.status = 'not sold'
        ) AS minimum_ticket_price,
        (
            SELECT COUNT(*)
            FROM ticket t2
            WHERE t2.event_id = e.event_id AND t2.status = 'not sold'
        ) AS available_tickets,
        (
            SELECT tt2.ticket_type_name
            FROM ticket_type tt2
            WHERE tt2.event_id = e.event_id
            ORDER BY tt2.ticket_type_name
            LIMIT 1
        ) AS sample_ticket_type
    FROM event e
    LEFT JOIN event_category ec ON ec.category_id = e.category_id
    WHERE e.event_name ILIKE :searchEventName
      AND e.event_city ILIKE :eventCityFilter
      AND e.event_date BETWEEN :eventDateFilterFrom AND :eventDateFilterTo
      AND (:categoryFilter::INT IS NULL OR e.category_id = :categoryFilter::INT)
      AND (
          :ticketTypeFilter::TEXT IS NULL
          OR EXISTS (
              SELECT 1 FROM ticket_type tt2
              WHERE tt2.event_id = e.event_id
              AND LOWER(tt2.ticket_type_name) = LOWER(:ticketTypeFilter::TEXT)
          )
      )
      AND e.event_status $statusClause
      AND (
          :includeNoTickets = 1
          OR (
              SELECT COUNT(*) FROM ticket t2
              WHERE t2.event_id = e.event_id AND t2.status = 'not sold'
          ) > 0
      )
    ORDER BY $orderBy
";

$stmt = $db_connection->prepare($sql);

$stmt->bindValue(':searchEventName', '%' . $searchEventName . '%', PDO::PARAM_STR);
$stmt->bindValue(':eventCityFilter', $searchEventCity ? "%$searchEventCity%" : '%', PDO::PARAM_STR);
$stmt->bindValue(':eventDateFilterFrom', $searchEventDateFrom ?: '1000-01-01', PDO::PARAM_STR);
$stmt->bindValue(':eventDateFilterTo', $searchEventDateTo ?: '3000-12-31', PDO::PARAM_STR);

if ($categoryFilter === null) {
    $stmt->bindValue(':categoryFilter', null, PDO::PARAM_NULL);
} else {
    $stmt->bindValue(':categoryFilter', $categoryFilter, PDO::PARAM_INT);
}

if ($ticketTypeFilter === null) {
    $stmt->bindValue(':ticketTypeFilter', null, PDO::PARAM_NULL);
} else {
    $stmt->bindValue(':ticketTypeFilter', $ticketTypeFilter, PDO::PARAM_STR);
}

$stmt->bindValue(':includeNoTickets', $includeNoTickets ? 1 : 0, PDO::PARAM_INT);

$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="/styles/search-test.css">
    <title>Tickify - Search Events</title>
    <script src="/javascript/search-test.js" defer></script>
</head>

<body>
    <?php
    include __DIR__ . '/../includes/General_header.php';
    ?>

    <main>
        <section class="search-page-title-section">
            <div>
                <h1>Search Page</h1>
                <p>Find events by name, city, date, or category.</p>
            </div>
        </section>

        <section class="search-page-search-section">
            <form method="GET" action="" class="search-page-form">
                <div class="search-page-search-bar">
                    <input type="text" name="search_term" placeholder="Event name" value="<?php echo htmlspecialchars($searchEventName ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" name="search">Search</button>
                </div>

                <div class="search-page-visible-filters">
                    <label class="field">
                        <span>City</span>
                        <input type="text" name="eventCityFilter" value="<?php echo htmlspecialchars($searchEventCity ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Amsterdam">
                    </label>
                    <label class="field">
                        <span>Date from</span>
                        <input type="date" name="eventDateFilterFrom" value="<?php echo htmlspecialchars($searchEventDateFrom ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </label>
                    <label class="field">
                        <span>Date to</span>
                        <input type="date" name="eventDateFilterTo" value="<?php echo htmlspecialchars($searchEventDateTo ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </label>
                    <label class="field">
                        <span>Category</span>
                        <select name="eventCategoryFilter" id="eventCategoryFilter">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo (int)$category['category_id']; ?>" <?php echo ($categoryFilter === (int)$category['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="field">
                        <span>Sort by</span>
                        <select name="orderBy" id="orderBy">
                            <option value="e.event_date ASC" <?php echo $orderBy === 'e.event_date ASC' ? 'selected' : ''; ?>>Date ascending</option>
                            <option value="e.event_date DESC" <?php echo $orderBy === 'e.event_date DESC' ? 'selected' : ''; ?>>Date descending</option>
                            <option value="minimum_ticket_price ASC" <?php echo $orderBy === 'minimum_ticket_price ASC' ? 'selected' : ''; ?>>Price ascending</option>
                            <option value="minimum_ticket_price DESC" <?php echo $orderBy === 'minimum_ticket_price DESC' ? 'selected' : ''; ?>>Price descending</option>
                            <option value="e.event_name ASC" <?php echo $orderBy === 'e.event_name ASC' ? 'selected' : ''; ?>>Name A-Z</option>
                        </select>
                    </label>
                </div>

                <div class="search-page-advanced">
                    <button type="button" class="collapsible" onclick="toggleFilter()" aria-expanded="true" aria-controls="filter">More filters</button>
                    <div class="filters active" id="filter">
                        <label class="field checkbox-field">
                            <input type="checkbox" name="includeInactive" <?php echo $includeInactive ? 'checked' : ''; ?>>
                            <span>Show inactive</span>
                        </label>
                        <label class="field checkbox-field">
                            <input type="checkbox" name="includeNoTickets" <?php echo $includeNoTickets ? 'checked' : ''; ?>>
                            <span>Show events without tickets</span>
                        </label>
                        <label class="field">
                            <span>Ticket type</span>
                            <select name="ticketTypeFilter" id="ticketTypeFilter">
                                <option value="">All ticket types</option>
                                <?php foreach ($ticketTypes as $ticketType): ?>
                                    <?php $normalizedTicketType = strtolower($ticketType); ?>
                                    <option value="<?php echo htmlspecialchars($normalizedTicketType, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($ticketTypeFilter === $normalizedTicketType) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ticketType, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="search-page-actions">
                    <button type="submit" name="search">Search</button>
                </div>
            </form>
        </section>
        <section class="search-page-search-results-section">

            <article class="search-page-results-container"> <!-- Search results section -->
                <h2>Search results</h2>
                <p class="result-count">Results: <?php echo count($events); ?></p>

                <?php if (empty($events)): ?>
                    <p class="empty-state">No events found. Adjust the filters.</p>
                <?php endif; ?>

                <?php foreach ($events as $row): ?>
                    <?php
                    $eventId = (int)$row['event_id'];
                    $initial = mb_substr($row['event_name'], 0, 1, 'UTF-8');
                    $price = $row['minimum_ticket_price'];
                    $priceLabel = $price !== null ? 'From €' . number_format((float)$price, 2) : 'No tickets';
                    $availableTickets = $row['available_tickets'] === null ? 0 : (int)$row['available_tickets'];
                    $eventDate = $row['event_date'] ? date('Y-m-d', strtotime($row['event_date'])) : '';
                    $eventTime = $row['event_start_time'] ? date('H:i', strtotime($row['event_start_time'])) : '';
                    $statusClass = preg_replace('/[^a-z0-9_-]/', '', strtolower($row['event_status'] ?? ''));
                    ?>

                    <a class="search-page-card-event" href="Event_Details.php?id=<?php echo $eventId; ?>">
                        <div class="search-page-card-event-logo">
                            <span><?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="search-page-event-card-content">
                            <div class="search-page-event-title-row">
                                <div class="title-block">
                                    <p class="search-page-event-title"><?php echo htmlspecialchars($row['event_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="search-page-event-subtitle"><?php echo htmlspecialchars($row['category_name'] ?? 'Kategorie', ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                <div class="price-block">
                                    <span class="search-page-event-price <?php echo $price === null ? 'missing' : ''; ?>">
                                        <?php echo htmlspecialchars($priceLabel, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                    <?php if (!empty($row['sample_ticket_type'])): ?>
                                        <span class="ticket-type-chip"><?php echo htmlspecialchars($row['sample_ticket_type'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="search-page-event-row">
                                <span class="search-page-event-meta-strong"><?php echo htmlspecialchars($eventDate . ($eventTime ? ' · ' . $eventTime : ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="search-page-event-meta-badge <?php echo $availableTickets === 0 ? 'muted' : ''; ?>">
                                    <?php echo $availableTickets > 0
                                        ? htmlspecialchars($availableTickets . ' tickets available', ENT_QUOTES, 'UTF-8')
                                        : 'No tickets'; ?>
                                </span>
                            </div>

                            <div class="search-page-event-row secondary">
                                <span><?php echo htmlspecialchars($row['event_city'], ENT_QUOTES, 'UTF-8') . ' · ' . htmlspecialchars($row['event_location_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="pill pill-status pill-<?php echo htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['event_status'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </article>
        </section>
    </main>

    <?php
    include __DIR__ . '/../includes/footer.php';
    ?>

</body>

</html>
