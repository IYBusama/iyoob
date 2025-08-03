<?php
session_start();
include('../includes/db.php');  // Make sure this path and file are correct

$name = $email = $password = "";
$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "❗ Email already registered. Please login.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO users (name, email, password, role) 
                                       VALUES ('$name', '$email', '$hashed_password', 'user')");
        if ($insert) {
            $success = "✅ Registration successful! <a href='login.php'>Login now</a>";
        } else {
            $error = "❌ Something went wrong. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration - Event System</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 40px; }
        .box {
            width: 400px; margin: auto; padding: 30px; background: white;
            box-shadow: 0 0 10px #ccc; border-radius: 8px;
        }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
<div class="box">
    <h2>User Registration</h2>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <input type="submit" value="Register">
    </form>
    <p>Already registered? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
