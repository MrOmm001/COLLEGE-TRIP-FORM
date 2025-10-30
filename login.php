<?php
session_start();

// If user is already logged in, redirect to appropriate page
if(isset($_SESSION['username'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'admin.php' : 'index.php'));
    exit();
}

$server = "localhost";
$username = "root";
$password = "";
$database = "trip";

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $pass = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

if ($user) {
        // Show debug information on screen
        $debug_info = "Debug Info:<br>";
        $debug_info .= "Email found in database: Yes<br>";
        $debug_info .= "Role: " . htmlspecialchars($user['role']) . "<br>";
        $debug_info .= "Password hash length: " . strlen($user['password']) . "<br>";
        $debug_info .= "Password verify result: " . (password_verify($pass, $user['password']) ? "true" : "false") . "<br>";
        
        // Do password verification and set session on success
        if (password_verify($pass, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            // Clear any previous error messages
            unset($_SESSION['error']);

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            // Show debug info together with the error so you can see why verification failed
            $error_message = $debug_info . "<br>Invalid password. Please check your password (case-sensitive).";
        }
    } else {
        $error_message = "Email not found. Please register first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nimapada Auto College</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 500px;
            margin: 60px auto;
            padding: 34px;
            background: linear-gradient(145deg, #4fcfd8ff, #ffffff);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        .error-message {
            color: #ff4444;
            margin: 10px 0;
            text-align: center;
        }
        .btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            background: #2fe2ecff;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body bgcolor="#699fceff">
    <div class="login-container">
        <h3 style="text-align: center;">Login to Your Account</h3>
        <?php if(isset($error_message)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <div style="position: relative;">
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    <button type="button" onclick="togglePassword()" style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">👁️</button>
                </div>
            </div>
            <button type="submit" class="btn">Login</button>
            <script>
            function togglePassword() {
                var x = document.getElementById("password");
                if (x.type === "password") {
                    x.type = "text";
                } else {
                    x.type = "password";
                }
            }
            </script>
        </form>
        <div class="register-link">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</body>
</html>
