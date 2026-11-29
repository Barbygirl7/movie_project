
<?php
session_start();

require_once "db.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

if (!isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin") {

    http_response_code(403);
    echo json_encode(["error" => "Admin access required"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);



if (!is_array($data) ||
    empty($data["title"]) ||
    !isset($data["release_year"]) ||
    !filter_var($data["release_year"], FILTER_VALIDATE_INT) ||
    ($data["release_year"] < 1888 || $data["release_year"] > 2100) ||
    !isset($data["duration"]) ||
    !filter_var($data["duration"], FILTER_VALIDATE_INT) ||
    $data["duration"] <= 0 ||
    empty($data["genre"]) ||
    empty($data["director"]) ||
    empty($data["language"]) ||
    empty($data["description"])) {

    http_response_code(400);
    echo json_encode([
        "error" => "All required movie fields must be provided with a valid duration"
    ]);
    exit;
}



$title = $data["title"];
$year = $data["release_year"] ?? null;
$duration = $data["duration"] ?? null;
$genre = $data["genre"] ?? null;
$director = $data["director"] ?? null;
$language = $data["language"] ?? null;
$description = $data["description"] ?? null;
$poster = $data["poster_url"] ?? null;

$sql = "INSERT INTO movies
(title, release_year, duration, genre, director,
language, description, poster_url)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "siisssss",
    $title, $year, $duration, $genre, $director,
    $language, $description, $poster
);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode([
        "message" => "Movie added successfully",
        "movie_id" => $conn->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to add movie"]);
}
