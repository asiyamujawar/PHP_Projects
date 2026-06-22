<?php
include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM leaves WHERE id='$id'";
mysqli_query($conn, $sql);

header("Location: my_leaves.php");
?>