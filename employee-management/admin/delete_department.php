
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM departments WHERE id='$id'";
if(mysqli_query($conn, $sql)){
    header("Location: manage_departments.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
