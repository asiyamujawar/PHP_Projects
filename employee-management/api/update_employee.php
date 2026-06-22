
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
    echo json_encode(["status" => "error", "message" => "Employee ID required"]);
    exit;
}

$id = $data['id'];
$name = isset($data['name']) ? $data['name'] : null;
$email = isset($data['email']) ? $data['email'] : null;
$department_id = isset($data['department_id']) ? $data['department_id'] : null;
$role = isset($data['role']) ? $data['role'] : null;

$updates = [];
if ($name) $updates[] = "name='$name'";
if ($email) $updates[] = "email='$email'";
if ($department_id !== null) $updates[] = "department_id=" . ($department_id ? "'$department_id'" : "NULL");
if ($role) $updates[] = "role='$role'";

if (empty($updates)) {
    echo json_encode(["status" => "error", "message" => "No updates provided"]);
    exit;
}

$sql = "UPDATE employees SET " . implode(", ", $updates) . " WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Employee updated"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
