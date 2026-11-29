
<?php

$databaseUrl = getenv("DATABASE_URL");
$db = parse_url($databaseUrl);

$conn = new mysqli(
    $db['host'],
    $db['user'],
    $db['pass'],
    ltrim($db['path'], '/'),
    $db['port'] ?? 3306
);

$conn->set_charset("utf8mb4");

?>

