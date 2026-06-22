
<?php
include("../config/db.php");
session_start();

header("Content-Type: application/json");

$sql = "SELECT * FROM departments";
$result = mysqli_query($conn, $sql);

$departments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $departments[] = $row;
}

echo json_encode(["status" => "success", "data" => $departments]);
?>
