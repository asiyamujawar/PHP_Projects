<?php
include("../config/db.php");

header("Content-Type: application/json");

// READ INPUT
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// VALIDATE INPUT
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
        "message" => "Name, email, password required"
    ]);
    exit();
}

$name = $data['name'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_BCRYPT);
$department_id = isset($data['department_id']) ? $data['department_id'] : null;

// CHECK DUPLICATE EMAIL
$check = "SELECT id FROM employees WHERE email='$email'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){
    echo json_encode([
        "status" => "error",
        "message" => "Email already exists"
    ]);
    exit();
}

// INSERT EMPLOYEE
$sql = "INSERT INTO employees (name, email, password, role, department_id)
        VALUES ('$name', '$email', '$password', 'employee', " . ($department_id ? "'$department_id'" : "NULL") . ")";

if(mysqli_query($conn, $sql)){
    echo json_encode([
        "status" => "success",
        "message" => "Employee registered successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error",
        "debug" => mysqli_error($conn)
    ]);
}
?>