<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome Admin <?php echo $_SESSION['name']; ?></p>
    <a href="manage_employees.php"><button>Manage Employees</button></a>
    <a href="manage_departments.php"><button>Manage Departments</button></a>
    <a href="../auth/logout.php"><button>Logout</button></a>
</div>

</body>
</html>