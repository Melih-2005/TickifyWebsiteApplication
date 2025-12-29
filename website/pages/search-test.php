<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$orderBy = 'e.event_date ASC';

$request = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$hasSearch = isset($request['search']) || !empty($request['search_term']);

if ($hasSearch) {
    $searchEventName = trim($request['search_term'] ?? '');
    $searchEventDateFrom = $request['eventDateFilterFrom'] ?? '';
    $searchEventDateTo = $request['eventDateFilterTo'] ?? '';
    $searchEventCity = $request['eventCityFilter'] ?? '';
    $searchEventCountry = $request['eventCountryFilter'] ?? '';
    $searchEventPrice = $request['eventPriceFilter'] ?? '';

    // order by
    $orderBy = $request['orderBy'] ?? 'e.event_date ASC';

    // whitelist allowed order by values
    $allowedOrderBy = [
        'e.event_date ASC',
        'e.event_date DESC',
        'minimum_ticket_price ASC',
        'minimum_ticket_price DESC',
    ];

    if (!in_array($orderBy, $allowedOrderBy, true)) {
        $orderBy = 'e.event_date ASC';
    }

    include_once '../includes/config.php';
    $db_connection = connect_db();

    $stmt = $db_connection->prepare(
        "
            SELECT
            e.event_id,
            e.event_name,
            e.event_date,
            e.event_location_name,
            e.event_country,
            e.event_city,
            e.event_description,
            e.total_tickets,
            e.event_image,
            MIN(tt.price) AS minimum_ticket_price
            FROM event e
            LEFT JOIN ticket t
            ON t.event_id = e.event_id
            AND t.status = 'not sold'
            LEFT JOIN ticket_type tt
            ON tt.ticket_type_id = t.ticket_type_id
            WHERE e.event_status = 'active'
            AND e.event_name ILIKE :searchEventName
            
            AND e.event_date BETWEEN :eventDateFilterFrom AND :eventDateFilterTo
            AND e.event_city ILIKE :eventCityFilter
            AND e.event_country ILIKE :eventCountryFilter
            AND tt.price <= :eventPriceFilter
            GROUP BY
            e.event_id,
            e.event_name
            
            ORDER BY $orderBy
        "
    );


    $stmtcounter = $db_connection->prepare("
        SELECT COUNT(*) 
        FROM event 
        WHERE event_name ILIKE :searchEventName
        ");

    $stmtQ = $stmt->execute([
        'searchEventName'     => '%' . $searchEventName . '%',
        'eventDateFilterFrom' => $searchEventDateFrom ?: '1000-01-01',
        'eventDateFilterTo'   => $searchEventDateTo ?: '3000-12-31',
        'eventCityFilter'     => $searchEventCity ? "%$searchEventCity%" : '%',
        'eventCountryFilter'  => $searchEventCountry ? "%$searchEventCountry%" : '%',
        'eventPriceFilter'    => $searchEventPrice ?: 1000,
    ]);
    $stmtcounterQ = $stmtcounter->execute(['searchEventName' => "%$searchEventName%"]);

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="/styles/search-test.css">
    <link rel="stylesheet" href="/styles/footer.css">
    <title>Tickify - Search Events</title>
    <script src="/javascript/search-test.js" defer></script>
    <script src="/javascript/price-range-slider.js" defer></script>
</head>

<body>
    <?php
    include __DIR__ . '/../includes/General_header.php';
    ?>

    <main>
        <section class="search-page-title-section"> <!-- Page title -->
            <h1>Search Page</h1>
        </section>
        <section class="search-page-search-section"> <!-- Filters section -->
            <form method="GET" action="">
                <div class="search-page-search-bar">
                    <div class="search-page-search-bar-input">
                        <input type="text" name="search_term" placeholder="Enter event name" value="<?php echo htmlspecialchars($searchEventName ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="search-page-search-bar-logo">
                        <button type="submit" name="search">Search</button>
                    </div>
                </div>
                <div>
                    <button type="button" class="collapsible" onclick="toggleFilter()">Filters &#9660;</button>
                    <div class="filters active" id="filter">
                        <div class="container">
                            <label for="eventDateFilterFrom">Event Date From:</label>
                            <input type="date" name="eventDateFilterFrom" value="<?php echo htmlspecialchars($searchEventDateFrom ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <label for="eventDateFilterTo">Event Date To:</label>
                            <input type="date" name="eventDateFilterTo" value="<?php echo htmlspecialchars($searchEventDateTo ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <!-- Price filter -->
                        <div class="container">
                            <label for="eventPriceFilter">Maximum Price:</label>
                            <input type="number" name="eventPriceFilter" value="<?php echo htmlspecialchars($searchEventPrice ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="container">
                            <!-- End of price filter -->
                            <label for="eventCityFilter">Event City:</label>
                            <input type="text" name="eventCityFilter" value="<?php echo htmlspecialchars($searchEventCity ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <label for="eventCountryFilter">Event Country:</label>
                            <input type="text" name="eventCountryFilter" value="<?php echo htmlspecialchars($searchEventCountry ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div>
                        <label for="orderBy">Order by:</label>
                        <select name="orderBy" id="orderBy">
                            <option value="e.event_date ASC" <?= $orderBy === 'e.event_date ASC' ? 'selected' : '' ?>>Date Ascending</option>
                            <option value="e.event_date DESC" <?= $orderBy === 'e.event_date DESC' ? 'selected' : '' ?>>Date Descending</option>
                            <option value="minimum_ticket_price ASC" <?= $orderBy === 'minimum_ticket_price ASC' ? 'selected' : '' ?>>Price Ascending</option>
                            <option value="minimum_ticket_price DESC" <?= $orderBy === 'minimum_ticket_price DESC' ? 'selected' : '' ?>>Price Descending</option>
                        </select>
                    </div>

            </form>
        </section>
        <section class="search-page-search-results-section">

            <article class="search-page-results-container"> <!-- Search results section -->
                <?php
                echo "<h2>Search Results:</h2>";
                echo "<p>Number of results: ";
                if (isset($stmtQ) && isset($stmtcounterQ)) {
                    echo $stmtcounter->fetchColumn() . "</p>";
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $event_id = (int)$row['event_id'];
                        echo "<a class='search-page-card-event' href='Event_Details.php?id=" . $event_id . "'>";

                        // Left logo / initial
                        echo    "<div class='search-page-card-event-logo'>";
                        $initial = mb_substr($row['event_name'], 0, 1, 'UTF-8');
                        echo        htmlspecialchars($initial, ENT_QUOTES, 'UTF-8');
                        echo    "</div>";

                        // Right content
                        echo    "<div class='search-page-event-card-content'>";

                        // Top row: title + price
                        echo        "<div class='search-page-event-title-row'>";
                        echo            "<p class='search-page-event-title'>";
                        echo                htmlspecialchars($row['event_name'], ENT_QUOTES, 'UTF-8');
                        echo            "</p>";

                        if ($row['minimum_ticket_price'] !== null) {
                            echo "<span class='search-page-event-price' data-price='" . htmlspecialchars($row['minimum_ticket_price'], ENT_QUOTES, 'UTF-8') . "'>";
                            echo "From €" . htmlspecialchars($row['minimum_ticket_price'], ENT_QUOTES, 'UTF-8');
                            echo "</span>";
                        } else {
                            echo "<span class='search-page-event-price missing'>";
                            echo "No tickets available";
                            echo "</span>";
                        }
                        echo        "</div>";

                        // Description
                        echo        "<p class='search-page-event-description'>";
                        echo            htmlspecialchars($row['event_description'], ENT_QUOTES, 'UTF-8');
                        echo        "</p>";

                        // Meta line: city, country; total_tickets; date
                        echo        "<p class='search-page-event-meta'>";
                        echo            htmlspecialchars($row['event_city'], ENT_QUOTES, 'UTF-8') . ", " .
                            htmlspecialchars($row['event_country'], ENT_QUOTES, 'UTF-8') . " · " .
                            htmlspecialchars($row['total_tickets'], ENT_QUOTES, 'UTF-8') . " tickets · ";

                        if (!empty($row['event_date'])) {
                            echo htmlspecialchars($row['event_date'], ENT_QUOTES, 'UTF-8');
                        }
                        echo        "</p>";

                        echo    "</div>"; // .search-page-event-card-content
                        echo "</a>";     // .search-page-card-event
                    }
                }
                ?>
            </article>
        </section>
    </main>

    <?php
    include __DIR__ . '/../includes/footer.php';
    ?>

</body>

</html>
