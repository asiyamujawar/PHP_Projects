<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
    echo json_encode(["status" => "error", "message" => "Event ID required"]);
    exit;
}

$id = $data['id'];
$title = isset($data['title']) ? $data['title'] : null;
$description = isset($data['description']) ? $data['description'] : null;
$event_date = isset($data['event_date']) ? $data['event_date'] : null;
$location = isset($data['location']) ? $data['location'] : null;

$updates = [];
if ($title) $updates[] = "title='$title'";
if ($description !== null) $updates[] = "description='$description'";
if ($event_date) $updates[] = "event_date='$event_date'";
if ($location) $updates[] = "location='$location'";

if (empty($updates)) {
    echo json_encode(["status" => "error", "message" => "No updates provided"]);
    exit;
}

$sql = "UPDATE events SET " . implode(", ", $updates) . " WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Event updated"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
