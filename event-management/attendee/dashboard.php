<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

// Get attendee details with event
$user_id = $_SESSION['user_id'];
$sql = "SELECT a.*, e.title as event_title, e.description as event_description, e.event_date, e.location
        FROM attendees a
        LEFT JOIN events e ON a.event_id = e.id
        WHERE a.id='$user_id'";
$result = mysqli_query($conn, $sql);
$attendee = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>Attendee Dashboard</h2>
    <p>Welcome <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>

    <div class="card">
        <h3>Your Details</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($attendee['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($attendee['email']); ?></p>
        <p><strong>Role:</strong> <?php echo ucfirst($attendee['role']); ?></p>
    </div>

    <div class="card">
        <h3>Registered Event</h3>
        <?php if($attendee['event_title']): ?>
            <p><strong>Event:</strong> <?php echo htmlspecialchars($attendee['event_title']); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($attendee['event_date']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($attendee['location']); ?></p>
            <?php if($attendee['event_description']): ?>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($attendee['event_description']); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <p>You are not registered for any event.</p>
        <?php endif; ?>
    </div>

    <a href="../auth/logout.php"><button class="secondary">Logout</button></a>
</div>

</body>
</html>
