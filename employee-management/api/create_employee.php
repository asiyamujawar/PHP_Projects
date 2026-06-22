
<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['name']) || !isset($data['email']) || !isset($data['password'])) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

$name = $data['name'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_BCRYPT);
$department_id = isset($data['department_id']) ? $data['department_id'] : null;
$role = isset($data['role']) ? $data['role'] : 'employee';

// Check duplicate email
$check = "SELECT id FROM employees WHERE email='$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    echo json_encode(["status" => "error", "message" => "Email already exists"]);
    exit;
}

$sql = "INSERT INTO employees (name, email, password, role, department_id)
        VALUES ('$name', '$email', '$password', '$role', " . ($department_id ? "'$department_id'" : "NULL") . ")";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Employee created"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
