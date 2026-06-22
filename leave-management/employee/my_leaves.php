<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM leaves WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
?>

<h2>My Leaves</h2>

<table border="1">
<tr>
    <th>Type</th>
    <th>Start</th>
    <th>End</th>
    <th>Reason</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['leave_type']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['end_date']; ?></td>
    <td><?php echo $row['reason']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<a href="delete_leave.php?id=<?php echo $row['id']; ?>">Delete</a>

<?php } ?>
</table>