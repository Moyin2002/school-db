<?php
ob_start();
session_start();
include("config/db.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']); // Add role
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already exists!";
    } else {
        $insert = mysqli_query($conn,
        "INSERT INTO users (full_name, email, password, role)
         VALUES ('$name','$email','$password','$role')"); // Include role
        if($insert){
            header("Location: index.php");
            exit();
        } else {
            $error = "Registration Failed. Try again!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width: 500px; margin-top: 80px;">
    <div class="card p-4 shadow">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <h2 class="text-center mb-4">Register</h2>
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <label>Register as:</label>
                <select name="role" class="form-control" required>
                    <option value="student">Student</option>
                    <option value="class_rep">Class Representative</option>
                </select>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
        </form>
        <p class="text-center mt-3">Already have an account? <a href="index.php">Login here</a></p>
    </div>
</div>
</body>
</html>