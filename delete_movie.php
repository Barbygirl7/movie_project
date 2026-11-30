
<?php
session_start();

require_once "db.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    http_response_code(405);
    echo json_encode(["error" => "DELETE method required"]);
    exit;
}

if (!isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    echo json_encode(["error" => "Admin access required"]);
    exit;
}

$movie_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$movie_id || $movie_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid movie ID required"]);
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM movies WHERE movie_id = ?"
);

$stmt->bind_param("i", $movie_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "message" => "Movie deleted successfully"
        ]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Movie not found"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to delete movie"]);
}

$stmt->close();
?>
