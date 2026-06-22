<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

// READ RAW INPUT
$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

// SAFETY CHECK (VERY IMPORTANT)
if(!$data){
    echo json_encode([
        "status" => "error",
        "message" => "No input received or invalid JSON"
    ]);
    exit();
}

// VALIDATE FIELDS
if(!isset($data['email']) || !isset($data['password'])){
    echo json_encode([
        "status" => "error",
        "message" => "Email and password required"
    ]);
    exit();
}

$email = $data['email'];
$password = $data['password'];

// DB query
$sql = "SELECT * FROM employees WHERE email='$email'";
$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

if($user && password_verify($password, $user['password'])){

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['name'];

    echo json_encode([
        "status" => "success",
        "role" => $user['role']
    ]);

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid credentials"
    ]);
}
?>