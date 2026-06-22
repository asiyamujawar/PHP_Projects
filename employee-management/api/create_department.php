
<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['name'])) {
    echo json_encode(["status" => "error", "message" => "Department name required"]);
    exit;
}

$name = $data['name'];
$description = isset($data['description']) ? $data['description'] : '';

$sql = "INSERT INTO departments (name, description) VALUES ('$name', '$description')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Department created"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
