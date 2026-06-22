
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$messageType = "";

// Get departments
$sql = "SELECT * FROM departments";
$result = mysqli_query($conn, $sql);

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    $sql = "INSERT INTO departments (name, description) VALUES ('$name', '$description')";
    if(mysqli_query($conn, $sql)){
        $message = "Department added successfully";
        $messageType = "success";
        $result = mysqli_query($conn, "SELECT * FROM departments");
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Departments | Employee Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="dashboard.php"><button class="secondary">← Back to Dashboard</button></a>
    <h2>Manage Departments</h2>
    
    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <h3>Add New Department</h3>
    <form method="POST">
        <label for="name">Department Name</label>
        <input type="text" id="name" name="name" placeholder="Enter department name" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter description" rows="4"></textarea>

        <div style="text-align: center;">
            <button type="submit" name="add">Add Department</button>
        </div>
    </form>

    <h3>Department List</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td>
                    <a href="edit_department.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete_department.php?id=<?php echo $row['id']; ?>" class="danger" onclick="return confirm('Are you sure you want to delete this department?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
