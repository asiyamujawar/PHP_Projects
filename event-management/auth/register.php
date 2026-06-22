<?php
include("../config/db.php");

$message = "";
$messageType = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $event_id = isset($_POST['event_id']) && !empty($_POST['event_id']) ? $_POST['event_id'] : null;

    // CHECK IF EMAIL EXISTS FIRST
    $check = "SELECT * FROM attendees WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){
        $message = "Email already exists. Try another one.";
        $messageType = "error";
    }
    else{

        $sql = "INSERT INTO attendees (name, email, password, role, event_id)
                VALUES ('$name', '$email', '$password', 'attendee', " . ($event_id ? "'$event_id'" : "NULL") . ")";

        if(mysqli_query($conn, $sql)){
            header("Location: login.php?registered=1");
            exit();
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Get events for dropdown
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="event_id">Event (Optional)</label>
        <select id="event_id" name="event_id">
            <option value="">Select Event (Optional)</option>
            <?php while($event = mysqli_fetch_assoc($events)) { ?>
                <option value="<?php echo $event['id']; ?>">
                    <?php echo htmlspecialchars($event['title']); ?> — <?php echo $event['event_date']; ?>
                </option>
            <?php } ?>
        </select>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
