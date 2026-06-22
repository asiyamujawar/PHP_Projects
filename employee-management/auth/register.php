<?php
include("../config/db.php");

$message = "";
$messageType = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $department_id = isset($_POST['department_id']) && !empty($_POST['department_id']) ? $_POST['department_id'] : null;

    // CHECK IF EMAIL EXISTS FIRST
    $check = "SELECT * FROM employees WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){
        $message = "Email already exists. Try another one.";
        $messageType = "error";
    }
    else{

        $sql = "INSERT INTO employees (name, email, password, role, department_id)
                VALUES ('$name', '$email', '$password', 'employee', " . ($department_id ? "'$department_id'" : "NULL") . ")";

        if(mysqli_query($conn, $sql)){
            $message = "Employee Registered Successfully! You can now login.";
            $messageType = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Get departments for dropdown
$departments = mysqli_query($conn, "SELECT * FROM departments");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Employee Management</title>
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

        <label for="department_id">Department</label>
        <select id="department_id" name="department_id">
            <option value="">Select Department (Optional)</option>
            <?php while($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
            <?php } ?>
        </select>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <div style="text-align: center;">
            <button type="submit" name="register">Register</button>
        </div>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>