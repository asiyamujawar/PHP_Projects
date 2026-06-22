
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

// Get department data
$sql = "SELECT * FROM departments WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$department = mysqli_fetch_assoc($result);

if(!$department){
    header("Location: manage_departments.php");
    exit();
}

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    $sql = "UPDATE departments SET name='$name', description='$description' WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: manage_departments.php");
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
    <title>Edit Department | Employee Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="manage_departments.php"><button class="secondary">← Back</button></a>
    <h2>Edit Department</h2>
    
    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <label for="name">Department Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($department['name']); ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($department['description']); ?></textarea>

        <div style="text-align: center;">
            <button type="submit" name="update">Update Department</button>
        </div>
    </form>
</div>

</body>
</html>
