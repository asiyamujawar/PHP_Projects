<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}
?>

<h2>Admin Dashboard</h2>

<p>Welcome Admin <?php echo $_SESSION['name']; ?></p>

<a href="manage_users.php"><button>Manage Users</button></a>
<a href="manage_leaves.php"><button>Manage Leaves</button></a>

<a href="../auth/logout.php"><button>Logout</button></a>