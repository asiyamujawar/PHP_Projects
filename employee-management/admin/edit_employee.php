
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

// Get employee data
$sql = "SELECT * FROM employees WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$employee = mysqli_fetch_assoc($result);

if(!$employee){
    header("Location: manage_employees.php");
    exit();
}

// Get departments
$departments = mysqli_query($conn, "SELECT * FROM departments");

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department_id = isset($_POST['department_id']) && !empty($_POST['department_id']) ? $_POST['department_id'] : null;
    $role = $_POST['role'];
    
    $sql = "UPDATE employees SET name='$name', email='$email', role='$role', department_id=" . ($department_id ? "'$department_id'" : "NULL") . " WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: manage_employees.php");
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
    <title>Edit Employee | Employee Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="manage_employees.php"><button class="secondary">← Back</button></a>
    <h2>Edit Employee</h2>
    
    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>

        <label for="department_id">Department</label>
        <select id="department_id" name="department_id">
            <option value="">Select Department</option>
            <?php while($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>" <?php if($employee['department_id'] == $dept['id']) echo 'selected'; ?>><?php echo htmlspecialchars($dept['name']); ?></option>
            <?php } ?>
        </select>

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="employee" <?php if($employee['role'] == 'employee') echo 'selected'; ?>>Employee</option>
            <option value="admin" <?php if($employee['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        </select>

        <div style="text-align: center;">
            <button type="submit" name="update">Update Employee</button>
        </div>
    </form>
</div>

</body>
</html>
