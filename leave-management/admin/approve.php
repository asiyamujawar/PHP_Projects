<?php
include("../config/db.php");

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE leaves SET status='Approved' WHERE id='$id'");

header("Location: manage_leaves.php");
?>