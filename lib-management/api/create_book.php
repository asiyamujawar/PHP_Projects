<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];
$title = $data['title'];
$author = $data['author'];
$isbn = $data['isbn'];
$description = $data['description'];

$sql = "INSERT INTO books (user_id, title, author, isbn, description, status)
        VALUES ('$user_id', '$title', '$author', '$isbn', '$description', 'Pending')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>