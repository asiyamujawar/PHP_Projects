<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<h2>Add Book</h2>

<form method="POST">

    <input type="text" name="title" placeholder="Book Title" required><br><br>

    <input type="text" name="author" placeholder="Author" required><br><br>

    <input type="text" name="isbn" placeholder="ISBN" required><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <button type="submit" name="add">Add Book</button>

</form>
<?php

if(isset($_POST['add'])){

    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $description = $_POST['description'];

    $sql = "INSERT INTO books
    (user_id, title, author, isbn, description, status)
    VALUES
    ('$user_id', '$title', '$author', '$isbn', '$description', 'Pending')";

    if(mysqli_query($conn, $sql)){
        echo "Book Added Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>