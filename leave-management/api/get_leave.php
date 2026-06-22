<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM leaves WHERE user_id='$user_id'");

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);
?>