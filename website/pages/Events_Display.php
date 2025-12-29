<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once '../includes/config.php';
$db = connect_db();

// Get search and filter parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'date_asc';

// Build query
$query = "
    SELECT 
        e.event_id,
        e.event_name,
        e.event_date,
        e.event_start_time,
        e.event_location_name,
        e.event_city,
        e.event_image,
        e.total_tickets,
        e.event_description,
        ec.category_name,
        ua.first_name,
        ua.last_name
    FROM event e
    JOIN event_category ec ON e.category_id = ec.category_id
    JOIN user_account ua ON e.host_id = ua.user_id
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
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Browse Events</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/footer.css">
    <link rel="stylesheet" href="../styles/Events_Display.css">
</head>

<body>
    <?php include_once '../includes/General_header.php'; ?>

    <div class="container">
        <h1>Browse Events</h1>

        <!-- Filters -->
        <div class="filters">
            <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; width: 100%;">
                <div class="filter-group">
                    <label for="search">Search Events</label>
                    <input type="text" id="search" name="search" placeholder="Event name, city..." value="<?= htmlspecialchars($search) ?>">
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

                <div class="filter-group">
                    <label for="sort">Sort By</label>
                    <select id="sort" name="sort">
                        <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Date (Earliest First)</option>
                        <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Date (Latest First)</option>
                        <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name (A-Z)</option>
                        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">Search</button>
                <a href="Events_Display.php" class="btn-clear">Clear</a>
            </form>
        </div>

        <!-- Events Grid -->
        <div class="events-grid">
            <?php if (empty($events)): ?>
                <div class="no-events">
                    <p>No events found. Try adjusting your search filters.</p>
                </div>
            <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <?php
                    $image_path = $event['event_image'] ? '../' . htmlspecialchars($event['event_image']) : '../Images/Profile_picture_space_holder.png';
                    if ($event['event_image'] && !file_exists($image_path)) {
                        $image_path = '../Images/Profile_picture_space_holder.png';
                    }
                    ?>
                    <div class="event-card" onclick="window.location.href='Event_Details.php?id=<?= $event['event_id'] ?>'">
                        <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($event['event_name']) ?>" class="event-image">
                        <div class="event-content">
                            <div class="event-category">
                                <?= htmlspecialchars($event['category_name']) ?>
                            </div>
                            <div class="event-title">
                                <?= htmlspecialchars($event['event_name']) ?>
                            </div>
                            <div class="event-info">
                                <strong>📅 <?= date('d.m.Y', strtotime($event['event_date'])) ?></strong><br>
                                <strong>🕐 <?= substr($event['event_start_time'], 0, 5) ?></strong>
                            </div>
                            <div class="event-location">
                                📍 <?= htmlspecialchars($event['event_city']) ?>
                            </div>
                            <div class="event-organizer">
                                By <?= htmlspecialchars($event['first_name'] . ' ' . $event['last_name']) ?>
                            </div>
                            <div class="event-description">
                                <?= htmlspecialchars(substr($event['event_description'], 0, 100)) ?>...
                            </div>
                            <div class="event-tickets">
                                <?= htmlspecialchars($event['total_tickets']) ?> tickets available
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include_once '../includes/footer.php'; ?>
</body>

</html>