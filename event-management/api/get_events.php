<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);

$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}

echo json_encode(["status" => "success", "data" => $events]);
?>
