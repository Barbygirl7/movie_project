<?php
require_once "db.php";

$sql = "SELECT * FROM movies";
$result = $conn->query($sql);

$movies = array();

while ($row = $result->fetch_assoc()) {
    $movies[] = $row;
}

header("Content-Type: application/json");
echo json_encode($movies);
