
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$messageType = "";

// Get employees with departments
$sql = "SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id";
$result = mysqli_query($conn, $sql);

// Get all departments for add/update forms
$departments = mysqli_query($conn, "SELECT * FROM departments");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $department_id = isset($_POST['department_id']) && !empty($_POST['department_id']) ? $_POST['department_id'] : null;
    $role = $_POST['role'];
    
    $check = "SELECT id FROM employees WHERE email='$email'";
    $check_result = mysqli_query($conn, $check);
    if(mysqli_num_rows($check_result) > 0){
        $message = "Email already exists";
        $messageType = "error";
    } else {
        $sql = "INSERT INTO employees (name, email, password, role, department_id) VALUES ('$name', '$email', '$password', '$role', " . ($department_id ? "'$department_id'" : "NULL") . ")";
        if(mysqli_query($conn, $sql)){
            $message = "Employee added successfully";
            $messageType = "success";
            // Refresh the result
            $result = mysqli_query($conn, "SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id");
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
    <title>Manage Employees | Employee Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <a href="dashboard.php"><button class="secondary">← Back to Dashboard</button></a>
    <h2>Manage Employees</h2>
    
    <?php if($message): ?>
        <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <h3>Add New Employee</h3>
    <form method="POST">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" required>

        <label for="department_id">Department</label>
        <select id="department_id" name="department_id">
            <option value="">Select Department</option>
            <?php mysqli_data_seek($departments, 0); while($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
            <?php } ?>
        </select>

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="employee">Employee</option>
            <option value="admin">Admin</option>
        </select>

        <div style="text-align: center;">
            <button type="submit" name="add">Add Employee</button>
        </div>
    </form>

    <h3>Employee List</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><span style="background: <?php echo $row['role'] === 'admin' ? '#ff6b6b' : '#667eea'; ?>; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo ucfirst($row['role']); ?></span></td>
                <td><?php echo $row['department_name'] ? htmlspecialchars($row['department_name']) : '<span style="color: #999;">Not Assigned</span>'; ?></td>
                <td>
                    <a href="edit_employee.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete_employee.php?id=<?php echo $row['id']; ?>" class="danger" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
