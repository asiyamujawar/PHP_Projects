<?php
include("../config/db.php");
session_start();

$id = $_GET['id'];

$sql = "SELECT * FROM leaves WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<h2>Update Leave</h2>

<form method="POST">

<input type="text" name="leave_type"
value="<?php echo $data['leave_type']; ?>"><br><br>

<input type="date" name="start_date"
value="<?php echo $data['start_date']; ?>"><br><br>

<input type="date" name="end_date"
value="<?php echo $data['end_date']; ?>"><br><br>

<textarea name="reason">
<?php echo $data['reason']; ?>
</textarea><br><br>

<button type="submit" name="update">Update</button>

</form>
<?php

if(isset($_POST['update'])){

    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];

    $sql = "UPDATE leaves SET
    leave_type='$leave_type',
    start_date='$start_date',
    end_date='$end_date',
    reason='$reason'
    WHERE id='$id'";

    mysqli_query($conn, $sql);

    echo "Updated Successfully";
}
?>