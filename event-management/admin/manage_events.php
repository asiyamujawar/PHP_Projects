<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$messageType = "";

// Get events
$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    $sql = "INSERT INTO events (title, description, event_date, location) VALUES ('$title', '$description', '$event_date', '$location')";
    if(mysqli_query($conn, $sql)){
        $message = "Event added successfully";
        $messageType = "success";
        $result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Events | Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="dashboard.php"><button class="secondary">← Back to Dashboard</button></a>
    <h2>Manage Events</h2>

    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <h3>Add New Event</h3>
    <form method="POST">
        <label for="title">Event Title</label>
        <input type="text" id="title" name="title" placeholder="Enter event title" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter event description" rows="4"></textarea>

        <label for="event_date">Event Date</label>
        <input type="date" id="event_date" name="event_date" required>

        <label for="location">Location</label>
        <input type="text" id="location" name="location" placeholder="Enter event location" required>

        <button type="submit" name="add">Add Event</button>
    </form>

    <h3>Event List</h3>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Location</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td>
                    <a href="edit_event.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete_event.php?id=<?php echo $row['id']; ?>" class="danger" onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
