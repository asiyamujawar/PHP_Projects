<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<h2>Employee Dashboard</h2>

<p>Welcome <?php echo $_SESSION['name']; ?></p>

<a href="apply_leave.php"><button>Apply Leave</button></a>
<a href="my_leaves.php"><button>My Leaves</button></a>

<a href="../auth/logout.php"><button>Logout</button></a>