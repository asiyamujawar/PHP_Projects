<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$messageType = "";

// Get attendees with events
$sql = "SELECT a.*, e.title as event_title FROM attendees a LEFT JOIN events e ON a.event_id = e.id";
$result = mysqli_query($conn, $sql);

// Get all events for add/update forms
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $event_id = isset($_POST['event_id']) && !empty($_POST['event_id']) ? $_POST['event_id'] : null;
    $role = $_POST['role'];

    $check = "SELECT id FROM attendees WHERE email='$email'";
    $check_result = mysqli_query($conn, $check);
    if(mysqli_num_rows($check_result) > 0){
        $message = "Email already exists";
        $messageType = "error";
    } else {
        $sql = "INSERT INTO attendees (name, email, password, role, event_id) VALUES ('$name', '$email', '$password', '$role', " . ($event_id ? "'$event_id'" : "NULL") . ")";
        if(mysqli_query($conn, $sql)){
            $message = "Attendee added successfully";
            $messageType = "success";
            $result = mysqli_query($conn, "SELECT a.*, e.title as event_title FROM attendees a LEFT JOIN events e ON a.event_id = e.id");
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Attendees | Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="dashboard.php"><button class="secondary">← Back to Dashboard</button></a>
    <h2>Manage Attendees</h2>

    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <h3>Add New Attendee</h3>
    <form method="POST">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" required>

        <label for="event_id">Event</label>
        <select id="event_id" name="event_id">
            <option value="">Select Event</option>
            <?php mysqli_data_seek($events, 0); while($event = mysqli_fetch_assoc($events)) { ?>
                <option value="<?php echo $event['id']; ?>">
                    <?php echo htmlspecialchars($event['title']); ?> — <?php echo $event['event_date']; ?>
                </option>
            <?php } ?>
        </select>

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="attendee">Attendee</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" name="add">Add Attendee</button>
    </form>

    <h3>Attendee List</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Event</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo ucfirst($row['role']); ?></td>
                <td><?php echo $row['event_title'] ? htmlspecialchars($row['event_title']) : 'Not Registered'; ?></td>
                <td>
                    <a href="edit_attendee.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete_attendee.php?id=<?php echo $row['id']; ?>" class="danger" onclick="return confirm('Are you sure you want to delete this attendee?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
