<?php
include("../config/db.php");

header("Content-Type: application/json");

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if(!$data){
    echo json_encode([
        "status" => "error",
        "message" => "Invalid or missing JSON input"
    ]);
    exit();
}

if(!isset($data['name']) || !isset($data['email']) || !isset($data['password'])){
    echo json_encode([
        "status" => "error",
        "message" => "Name, email, and password required"
    ]);
    exit();
}

$name = $data['name'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_BCRYPT);
$event_id = isset($data['event_id']) ? $data['event_id'] : null;

// CHECK DUPLICATE EMAIL
$check = "SELECT id FROM attendees WHERE email='$email'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){
    echo json_encode([
        "status" => "error",
        "message" => "Email already exists"
    ]);
    exit();
}

$sql = "INSERT INTO attendees (name, email, password, role, event_id)
        VALUES ('$name', '$email', '$password', 'attendee', " . ($event_id ? "'$event_id'" : "NULL") . ")";

if(mysqli_query($conn, $sql)){
    echo json_encode([
        "status" => "success",
        "message" => "Attendee registered successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error",
        "debug" => mysqli_error($conn)
    ]);
}
?>
