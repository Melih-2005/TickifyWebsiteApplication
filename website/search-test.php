<?php

$username = getenv("POSTGRES_USER");
$password = getenv("POSTGRES_PASSWORD");
$db_name = getenv("POSTGRES_DB");
$port = 5432;
$dsn = "pgsql:host=db;port=$port;dbname=$db_name";

$GLOBALS['db'] = new PDO($dsn, $username, $password);
$GLOBALS['db']->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$GLOBALS['db']->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

if (isset($_POST['search'])) {
    $searchEventName = $_POST['search_term'];

    $stmt = $GLOBALS['db']->prepare("SELECT event_name, base_price, event_description, title_image FROM event WHERE event_name ILIKE :searchEventName");
    $stmtcounter = $GLOBALS['db']->prepare("SELECT COUNT(event_name) FROM event WHERE event_name ILIKE :searchEventName");

    $stmt->execute(['searchEventName' => "%$searchEventName%"]);
    $stmtcounter->execute(['searchEventName' => "%$searchEventName%"]);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/styles/search-test.css">
    <script src="javascript/search-test.js" defer></script>
</head>

<body>
    <h1>Search Test Page</h1>
    <form method="POST" action="">
        <input type="text" name="search_term" placeholder="Enter event name">
        <button type="submit" name="search">Search</button>
    </form>
    <section>
        <h2>Filters</h2>
        <button type="button" class="collapsible" onClick="toggleFilter()"> <!-- id="filter">-->
            Filter
        </button>
        <div id="filter" class="content active">
            filtercontent
        </div>
    </section>
    <article>
        <?php
        if (isset($stmt)) {
            echo "<h2>Search Results:</h2>";
            echo "<p>Number of results: " . $stmtcounter->fetchColumn() . "</p>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div>
                        <div class='card-event-logo'>
                            <img src='media/" . htmlspecialchars($row['title_image'], ENT_QUOTES, 'UTF-8') . "' alt='Event Logo'>
                        </div>
                        <div class='event_card-content'>
                        
                            <p class ='upper_row'>
                                " . htmlspecialchars($row['event_name'], ENT_QUOTES, 'UTF-8') . "
                                " . htmlspecialchars($row['base_price'], ENT_QUOTES, 'UTF-8') . "
                            </p>
                            <p class='lower_row'>
                                " . htmlspecialchars($row['event_description'], ENT_QUOTES, 'UTF-8') . "
                            </p>
                        </div>
                    </div>";
            }
        }
        ?>
    </article>
</body>

</html>