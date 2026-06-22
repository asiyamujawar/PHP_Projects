<?php
include("../config/db.php");
session_start();

$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<h2>Manage Books</h2>

<table border="1">

<tr>
<th>Title</th>
<th>Author</th>
<th>ISBN</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['isbn']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>

<a href="approve.php?id=<?php echo $row['id']; ?>">Approve</a>
<a href="reject.php?id=<?php echo $row['id']; ?>">Reject</a>

</td>
</tr>

<?php } ?>

</table>
