<?php
// test_login.php - Test file to verify admin login process
error_reporting(E_ALL);
ini_set('display_errors', 1);

$server = "localhost";
$username = "root";
$password = "";
$database = "trip";

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create fresh admin account
$admin_password = 'admin123';
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);

// First, remove old admin account
$sql = "DELETE FROM users WHERE email='admin@college.com'";
mysqli_query($con, $sql);

// Create new admin account
$sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "sss", $username_admin, $email_admin, $admin_hash);

$username_admin = "Administrator";
$email_admin = "admin@college.com";

if (mysqli_stmt_execute($stmt)) {
    echo "<p>Admin account created successfully!</p>";
} else {
    echo "<p>Error creating admin account: " . mysqli_error($con) . "</p>";
}

// Verify the account
$sql = "SELECT * FROM users WHERE email=?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $email_admin);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

echo "<h2>Admin Account Details:</h2>";
echo "<pre>";
echo "Username: " . htmlspecialchars($user['username']) . "\n";
echo "Email: " . htmlspecialchars($user['email']) . "\n";
echo "Role: " . htmlspecialchars($user['role']) . "\n";
echo "Password Hash Length: " . strlen($user['password']) . "\n";
echo "</pre>";

// Test password verification
echo "<h2>Password Verification Test:</h2>";
if (password_verify($admin_password, $user['password'])) {
    echo "<p style='color:green'>✅ Password verification successful!</p>";
} else {
    echo "<p style='color:red'>❌ Password verification failed!</p>";
}

// Display login instructions
echo "<h2>Login Instructions:</h2>";
echo "<p>Use these credentials to login:</p>";
echo "<ul>";
echo "<li>Email: admin@college.com</li>";
echo "<li>Password: admin123</li>";
echo "</ul>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
?>