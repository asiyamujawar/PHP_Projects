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

// Get event data
$sql = "SELECT * FROM events WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$event = mysqli_fetch_assoc($result);

if(!$event){
    header("Location: manage_events.php");
    exit();
}

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    $sql = "UPDATE events SET title='$title', description='$description', event_date='$event_date', location='$location' WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: manage_events.php");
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
    <title>Edit Event | Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="manage_events.php"><button class="secondary">← Back</button></a>
    <h2>Edit Event</h2>

    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="title">Event Title</label>
        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($event['description']); ?></textarea>

        <label for="event_date">Event Date</label>
        <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>

        <label for="location">Location</label>
        <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required>

        <button type="submit" name="update">Update Event</button>
    </form>
</div>

</body>
</html>
