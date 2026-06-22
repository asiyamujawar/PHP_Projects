<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM books WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
?>

<h2>My Books</h2>

<table border="1">
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>ISBN</th>
    <th>Description</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['author']; ?></td>
    <td><?php echo $row['isbn']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<a href="delete_book.php?id=<?php echo $row['id']; ?>">Delete</a>

<?php } ?>
</table>
