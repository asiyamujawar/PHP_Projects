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
    echo json_encode(["status" => "error", "message" => "Attendee ID required"]);
    exit;
}

$id = $data['id'];
$name = isset($data['name']) ? $data['name'] : null;
$email = isset($data['email']) ? $data['email'] : null;
$event_id = isset($data['event_id']) ? $data['event_id'] : null;
$role = isset($data['role']) ? $data['role'] : null;

$updates = [];
if ($name) $updates[] = "name='$name'";
if ($email) $updates[] = "email='$email'";
if ($event_id !== null) $updates[] = "event_id=" . ($event_id ? "'$event_id'" : "NULL");
if ($role) $updates[] = "role='$role'";

if (empty($updates)) {
    echo json_encode(["status" => "error", "message" => "No updates provided"]);
    exit;
}

$sql = "UPDATE attendees SET " . implode(", ", $updates) . " WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Attendee updated"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
