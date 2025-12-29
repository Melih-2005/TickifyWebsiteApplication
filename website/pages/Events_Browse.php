<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once '../includes/config.php';
$db = connect_db();

// Get search and filter parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$city_filter = isset($_GET['city']) ? $_GET['city'] : '';
$country_filter = isset($_GET['country']) ? $_GET['country'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'date_asc';
$view = isset($_GET['view']) ? $_GET['view'] : 'card';

// Build query with ticket price
$query = "
    SELECT 
        e.event_id,
        e.event_name,
        e.event_date,
        e.event_start_time,
        e.event_location_name,
        e.event_city,
        e.event_country,
        e.event_image,
        e.total_tickets,
        e.event_description,
        ec.category_name,
        ua.first_name,
        ua.last_name,
        MIN(tt.price) AS minimum_price,
        COUNT(CASE WHEN t.status = 'not sold' THEN 1 END) AS available_tickets
    FROM event e
    JOIN event_category ec ON e.category_id = ec.category_id
    JOIN user_account ua ON e.host_id = ua.user_id
    LEFT JOIN ticket t ON t.event_id = e.event_id
    LEFT JOIN ticket_type tt ON tt.ticket_type_id = t.ticket_type_id
    WHERE e.event_status = 'active'
";

$params = [];

// Add search filter
if ($search) {
    $query .= " AND (e.event_name ILIKE :search OR e.event_description ILIKE :search OR e.event_city ILIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

// Add category filter
if ($category_filter) {
    $query .= " AND e.category_id = :category";
    $params[':category'] = (int)$category_filter;
}

// Add city filter
if ($city_filter) {
    $query .= " AND e.event_city ILIKE :city";
    $params[':city'] = '%' . $city_filter . '%';
}

// Add country filter
if ($country_filter) {
    $query .= " AND e.event_country ILIKE :country";
    $params[':country'] = '%' . $country_filter . '%';
}

// Add date range filter
if ($date_from) {
    $query .= " AND e.event_date >= :date_from";
    $params[':date_from'] = $date_from;
}
if ($date_to) {
    $query .= " AND e.event_date <= :date_to";
    $params[':date_to'] = $date_to;
}

// Group by for aggregation
$query .= " GROUP BY e.event_id, ec.category_name, ua.first_name, ua.last_name";

// Add price filter after grouping (using HAVING)
if ($max_price) {
    $query .= " HAVING MIN(tt.price) <= :max_price OR MIN(tt.price) IS NULL";
    $params[':max_price'] = (float)$max_price;
}

// Add sorting
switch ($sort) {
    case 'date_desc':
        $query .= " ORDER BY e.event_date DESC";
        break;
    case 'name':
        $query .= " ORDER BY e.event_name ASC";
        break;
    case 'name_desc':
        $query .= " ORDER BY e.event_name DESC";
        break;
    case 'price_asc':
        $query .= " ORDER BY MIN(tt.price) ASC NULLS LAST";
        break;
    case 'price_desc':
        $query .= " ORDER BY MIN(tt.price) DESC NULLS LAST";
        break;
    default: // date_asc
        $query .= " ORDER BY e.event_date ASC";
}

$stmt = $db->prepare($query);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Get all categories for filter
$cat_stmt = $db->prepare("SELECT * FROM event_category ORDER BY category_name");
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll();

$event_count = count($events);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Browse Events</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/footer.css">
    <link rel="stylesheet" href="../styles/Events_Browse.css">
</head>

<body>
    <?php include_once '../includes/General_header.php'; ?>

    <div class="container">
        <h1>Browse Events</h1>

        <!-- Filters -->
        <div class="filters-wrapper">
            <button type="button" class="toggle-filters-btn" onclick="toggleFilters()">
                <span id="filter-text">Show Filters</span>
                <span id="filter-arrow">▼</span>
            </button>

            <form method="GET" class="filters" id="filters-form">
                <div class="filters-row">
                    <div class="filter-group">
                        <label for="search">Search Events</label>
                        <input type="text" id="search" name="search" placeholder="Event name or description..." value="<?= htmlspecialchars($search) ?>">
                    </div>

                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>" <?= $category_filter == $cat['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="filters-row">
                    <div class="filter-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="City name..." value="<?= htmlspecialchars($city_filter) ?>">
                    </div>

                    <div class="filter-group">
                        <label for="country">Country</label>
                        <input type="text" id="country" name="country" placeholder="Country name..." value="<?= htmlspecialchars($country_filter) ?>">
                    </div>
                </div>

                <div class="filters-row">
                    <div class="filter-group">
                        <label for="date_from">Date From</label>
                        <input type="date" id="date_from" name="date_from" value="<?= htmlspecialchars($date_from) ?>">
                    </div>

                    <div class="filter-group">
                        <label for="date_to">Date To</label>
                        <input type="date" id="date_to" name="date_to" value="<?= htmlspecialchars($date_to) ?>">
                    </div>

                    <div class="filter-group">
                        <label for="max_price">Max Price (€)</label>
                        <input type="number" id="max_price" name="max_price" placeholder="Maximum price..." min="0" step="0.01" value="<?= htmlspecialchars($max_price) ?>">
                    </div>
                </div>

                <div class="filters-row">
                    <div class="filter-group">
                        <label for="sort">Sort By</label>
                        <select id="sort" name="sort">
                            <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Date (Earliest First)</option>
                            <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Date (Latest First)</option>
                            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name (A-Z)</option>
                            <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price (Low to High)</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price (High to Low)</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">Apply Filters</button>
                        <a href="Events_Browse.php" class="btn-clear">Clear All</a>
                    </div>
                </div>

                <input type="hidden" name="view" value="<?= htmlspecialchars($view) ?>">
            </form>
        </div>

        <!-- Results Header -->
        <div class="results-header">
            <div class="results-count">
                <strong><?= $event_count ?></strong> <?= $event_count === 1 ? 'event' : 'events' ?> found
            </div>
            <div class="view-toggle">
                <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'card'])) ?>" class="view-btn <?= $view === 'card' ? 'active' : '' ?>">
                    <span>⊞</span> Card View
                </a>
                <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'list'])) ?>" class="view-btn <?= $view === 'list' ? 'active' : '' ?>">
                    <span>☰</span> List View
                </a>
            </div>
        </div>

        <!-- Events Display -->
        <?php if (empty($events)): ?>
            <div class="no-events">
                <p>No events found. Try adjusting your search filters.</p>
            </div>
        <?php else: ?>
            <div class="events-<?= $view === 'list' ? 'list' : 'grid' ?>">
                <?php foreach ($events as $event): ?>
                    <?php
                    $image_path = $event['event_image'] ? '../' . htmlspecialchars($event['event_image']) : '../Images/Profile_picture_space_holder.png';
                    if ($event['event_image'] && !file_exists($image_path)) {
                        $image_path = '../Images/Profile_picture_space_holder.png';
                    }
                    ?>

                    <?php if ($view === 'list'): ?>
                        <!-- List View -->
                        <div class="event-list-item" onclick="window.location.href='Event_Details.php?id=<?= $event['event_id'] ?>'">
                            <div class="event-list-image">
                                <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($event['event_name']) ?>">
                            </div>
                            <div class="event-list-content">
                                <div class="event-list-header">
                                    <div>
                                        <span class="event-category"><?= htmlspecialchars($event['category_name']) ?></span>
                                        <h3 class="event-title"><?= htmlspecialchars($event['event_name']) ?></h3>
                                    </div>
                                    <?php if ($event['minimum_price'] !== null): ?>
                                        <div class="event-price">From €<?= number_format($event['minimum_price'], 2) ?></div>
                                    <?php else: ?>
                                        <div class="event-price no-price">Price TBA</div>
                                    <?php endif; ?>
                                </div>
                                <p class="event-description"><?= htmlspecialchars(substr($event['event_description'], 0, 150)) ?>...</p>
                                <div class="event-list-meta">
                                    <span>📅 <?= date('d.m.Y', strtotime($event['event_date'])) ?></span>
                                    <span>🕐 <?= substr($event['event_start_time'], 0, 5) ?></span>
                                    <span>📍 <?= htmlspecialchars($event['event_city']) ?>, <?= htmlspecialchars($event['event_country']) ?></span>
                                    <span>👤 <?= htmlspecialchars($event['first_name'] . ' ' . $event['last_name']) ?></span>
                                    <span>🎫 <?= (int)$event['available_tickets'] ?> available</span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Card View -->
                        <div class="event-card" onclick="window.location.href='Event_Details.php?id=<?= $event['event_id'] ?>'">
                            <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($event['event_name']) ?>" class="event-image">
                            <div class="event-content">
                                <div class="event-category">
                                    <?= htmlspecialchars($event['category_name']) ?>
                                </div>
                                <div class="event-title">
                                    <?= htmlspecialchars($event['event_name']) ?>
                                </div>
                                <?php if ($event['minimum_price'] !== null): ?>
                                    <div class="event-price-tag">From €<?= number_format($event['minimum_price'], 2) ?></div>
                                <?php else: ?>
                                    <div class="event-price-tag no-price">Price TBA</div>
                                <?php endif; ?>
                                <div class="event-info">
                                    <strong>📅 <?= date('d.m.Y', strtotime($event['event_date'])) ?></strong><br>
                                    <strong>🕐 <?= substr($event['event_start_time'], 0, 5) ?></strong>
                                </div>
                                <div class="event-location">
                                    📍 <?= htmlspecialchars($event['event_city']) ?>, <?= htmlspecialchars($event['event_country']) ?>
                                </div>
                                <div class="event-organizer">
                                    By <?= htmlspecialchars($event['first_name'] . ' ' . $event['last_name']) ?>
                                </div>
                                <div class="event-description">
                                    <?= htmlspecialchars(substr($event['event_description'], 0, 100)) ?>...
                                </div>
                                <div class="event-tickets">
                                    <?= (int)$event['available_tickets'] ?> tickets available
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include_once '../includes/footer.php'; ?>

    <script>
        function toggleFilters() {
            const form = document.getElementById('filters-form');
            const text = document.getElementById('filter-text');
            const arrow = document.getElementById('filter-arrow');
            
            form.classList.toggle('hidden');
            
            if (form.classList.contains('hidden')) {
                text.textContent = 'Show Filters';
                arrow.textContent = '▼';
            } else {
                text.textContent = 'Hide Filters';
                arrow.textContent = '▲';
            }
        }
    </script>
</body>

</html>
