<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];
$type = $data['leave_type'];
$start = $data['start_date'];
$end = $data['end_date'];
$reason = $data['reason'];

$sql = "INSERT INTO leaves (user_id, leave_type, start_date, end_date, reason, status)
        VALUES ('$user_id', '$type', '$start', '$end', '$reason', 'Pending')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>