<?php
include("../config/db.php");
session_start();

$sql = "SELECT * FROM leaves";
$result = mysqli_query($conn, $sql);
?>

<h2>Manage Leaves</h2>

<table border="1">

<tr>
<th>User ID</th>
<th>Type</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['leave_type']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>

<a href="approve.php?id=<?php echo $row['id']; ?>">Approve</a>
<a href="reject.php?id=<?php echo $row['id']; ?>">Reject</a>

</td>
</tr>

<?php } ?>

</table>