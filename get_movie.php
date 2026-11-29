<?php
require_once "db.php";

header("Content-Type: application/json");

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid movie ID"]);
    exit;
}

$sql = "SELECT * FROM movies WHERE movie_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$movie = $result->fetch_assoc();

if ($movie) {
    echo json_encode($movie);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Movie not found"]);
}
