<?php
include("../config/db.php");

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE books SET status='Approved' WHERE id='$id'");

header("Location: manage_books.php");
?>