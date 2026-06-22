<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<h2>Employee Dashboard</h2>

<p>Welcome <?php echo $_SESSION['name']; ?></p>

<a href="add_book.php"><button>Add Book</button></a>
<a href="my_books.php"><button>My Books</button></a>

<a href="../auth/logout.php"><button>Logout</button></a>