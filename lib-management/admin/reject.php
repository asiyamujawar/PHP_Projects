<?php
include("../config/db.php");

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE books SET status='Rejected' WHERE id='$id'");

header("Location: manage_books.php");
?>