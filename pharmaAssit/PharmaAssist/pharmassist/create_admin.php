<?php
require_once 'config.php';

// This script creates the default admin user
// Run this ONCE after creating the database

$username = 'admin';
$password = 'admin123';
$full_name = 'Pharmacy Administrator';
$email = 'admin@pharmassist.ug';

// Check if admin already exists
$check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");

if (mysqli_num_rows($check) > 0) {
    echo "❌ Admin user already exists!<br>";
    echo "<a href='login.php'>Go to Login Page</a>";
} else {
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert admin user
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $hashed_password, $full_name, $email);
    
    if ($stmt->execute()) {
        echo "✅ <strong>Admin user created successfully!</strong><br><br>";
        echo "Login credentials:<br>";
        echo "<strong>Username:</strong> admin<br>";
        echo "<strong>Password:</strong> admin123<br><br>";
        echo "<a href='login.php' style='padding: 10px 20px; background: #2c5f2d; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
    } else {
        echo "❌ Error creating admin user: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin - PharmAssist</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        div {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div>
        <h2 style="color: #2c5f2d;">🏥 PharmAssist - Admin Setup</h2>
        <hr style="margin: 20px 0;">
        <?php
        // Script output appears here
        ?>
    </div>
</body>
</html>