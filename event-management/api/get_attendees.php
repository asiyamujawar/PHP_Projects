<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$sql = "SELECT a.*, e.title as event_title FROM attendees a LEFT JOIN events e ON a.event_id = e.id";
$result = mysqli_query($conn, $sql);

$attendees = [];
while ($row = mysqli_fetch_assoc($result)) {
    $attendees[] = $row;
}

echo json_encode(["status" => "success", "data" => $attendees]);
?>
