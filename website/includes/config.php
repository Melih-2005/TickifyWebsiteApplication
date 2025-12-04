<?php
function connect_db()
{
    // Database connection
    $username = getenv("POSTGRES_USER");
    $password = getenv("POSTGRES_PASSWORD");
    $db_name = getenv("POSTGRES_DB");
    $port = 5432;
    $dsn = "pgsql:host=db;port=$port;dbname=$db_name";

    try {
        $GLOBALS['db'] = new PDO($dsn, $username, $password);
        $GLOBALS['db']->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $GLOBALS['db']->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
    return $GLOBALS['db'];
}
