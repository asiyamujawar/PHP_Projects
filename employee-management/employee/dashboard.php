<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

// Get employee details with department
$user_id = $_SESSION['user_id'];
$sql = "SELECT e.*, d.name as department_name, d.description as department_description FROM employees e LEFT JOIN departments d ON e.department_id = d.id WHERE e.id='$user_id'";
$result = mysqli_query($conn, $sql);
$employee = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Employee Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>Employee Dashboard</h2>
    <p>Welcome <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>
    
    <div class="card">
        <h3>Your Details</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($employee['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($employee['email']); ?></p>
        <p><strong>Role:</strong> <span style="background: <?php echo $employee['role'] === 'admin' ? '#ff6b6b' : '#667eea'; ?>; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo ucfirst($employee['role']); ?></span></p>
        <p><strong>Department:</strong> <?php echo $employee['department_name'] ? htmlspecialchars($employee['department_name']) : '<span style="color: #999;">Not Assigned</span>'; ?></p>
        <?php if($employee['department_description']) { ?>
            <p><strong>Department Description:</strong> <?php echo htmlspecialchars($employee['department_description']); ?></p>
        <?php } ?>
    </div>

    <a href="../auth/logout.php"><button class="secondary">Logout</button></a>
</div>

</body>
</html>