<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['title']) || !isset($data['event_date']) || !isset($data['location'])) {
    echo json_encode(["status" => "error", "message" => "Title, event date, and location are required"]);
    exit;
}

$title = $data['title'];
$description = isset($data['description']) ? $data['description'] : '';
$event_date = $data['event_date'];
$location = $data['location'];

$sql = "INSERT INTO events (title, description, event_date, location) VALUES ('$title', '$description', '$event_date', '$location')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Event created"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
