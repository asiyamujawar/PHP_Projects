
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
    echo json_encode(["status" => "error", "message" => "Department ID required"]);
    exit;
}

$id = $data['id'];
$name = isset($data['name']) ? $data['name'] : null;
$description = isset($data['description']) ? $data['description'] : null;

$updates = [];
if ($name) $updates[] = "name='$name'";
if ($description !== null) $updates[] = "description='$description'";

if (empty($updates)) {
    echo json_encode(["status" => "error", "message" => "No updates provided"]);
    exit;
}

$sql = "UPDATE departments SET " . implode(", ", $updates) . " WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Department updated"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
