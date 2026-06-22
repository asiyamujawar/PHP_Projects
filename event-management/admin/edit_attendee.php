<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$messageType = "";

$id = $_GET['id'];

// Get attendee data
$sql = "SELECT * FROM attendees WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$attendee = mysqli_fetch_assoc($result);

if(!$attendee){
    header("Location: manage_attendees.php");
    exit();
}

// Get events
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $event_id = isset($_POST['event_id']) && !empty($_POST['event_id']) ? $_POST['event_id'] : null;
    $role = $_POST['role'];

    $sql = "UPDATE attendees SET name='$name', email='$email', role='$role', event_id=" . ($event_id ? "'$event_id'" : "NULL") . " WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: manage_attendees.php");
        exit();
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendee | Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="manage_attendees.php"><button class="secondary">← Back</button></a>
    <h2>Edit Attendee</h2>

    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($attendee['name']); ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($attendee['email']); ?>" required>

        <label for="event_id">Event</label>
        <select id="event_id" name="event_id">
            <option value="">Select Event</option>
            <?php while($event = mysqli_fetch_assoc($events)) { ?>
                <option value="<?php echo $event['id']; ?>" <?php if($attendee['event_id'] == $event['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($event['title']); ?> — <?php echo $event['event_date']; ?>
                </option>
            <?php } ?>
        </select>

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="attendee" <?php if($attendee['role'] == 'attendee') echo 'selected'; ?>>Attendee</option>
            <option value="admin" <?php if($attendee['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        </select>

        <button type="submit" name="update">Update Attendee</button>
    </form>
</div>

</body>
</html>
