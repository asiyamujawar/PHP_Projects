<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<h2>Apply Leave</h2>

<form method="POST">

    <input type="text" name="leave_type" placeholder="Leave Type" required><br><br>

    <input type="date" name="start_date" required><br><br>

    <input type="date" name="end_date" required><br><br>

    <textarea name="reason" placeholder="Reason"></textarea><br><br>

    <button type="submit" name="apply">Apply</button>

</form>
<?php

if(isset($_POST['apply'])){

    $user_id = $_SESSION['user_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO leaves
    (user_id, leave_type, start_date, end_date, reason, status)
    VALUES
    ('$user_id', '$leave_type', '$start_date', '$end_date', '$reason', 'Pending')";

    if(mysqli_query($conn, $sql)){
        echo "Leave Applied Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>