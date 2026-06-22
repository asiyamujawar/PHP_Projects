<?php
include("../config/db.php");
session_start();

$id = $_GET['id'];

$sql = "SELECT * FROM books WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<h2>Update Book</h2>

<form method="POST">

<input type="text" name="title"
value="<?php echo $data['title']; ?>"><br><br>

<input type="text" name="author"
value="<?php echo $data['author']; ?>"><br><br>

<input type="text" name="isbn"
value="<?php echo $data['isbn']; ?>"><br><br>

<textarea name="description">
<?php echo $data['description']; ?>
</textarea><br><br>

<button type="submit" name="update">Update</button>

</form>
<?php

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $description = $_POST['description'];

    $sql = "UPDATE books SET
    title='$title',
    author='$author',
    isbn='$isbn',
    description='$description'
    WHERE id='$id'";

    mysqli_query($conn, $sql);

    echo "Updated Successfully";
}
?>