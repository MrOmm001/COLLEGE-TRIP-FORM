<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "trip";

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) die("Connection failed: " . mysqli_connect_error());

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $pass = $_POST['password'];

    // Check if email already exists
    $check_sql = "SELECT * FROM users WHERE email = ?";
    $check_stmt = mysqli_prepare($con, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($result) > 0) {
        echo "❌ Email already registered! Please <a href='login.php'>login</a> instead.";
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        // Verify the hash works immediately
        if (!password_verify($pass, $hashed_pass)) {
            echo "❌ Error: Password hashing verification failed";
            exit;
        }

        // Use prepared statement for insert
        $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $user, $email, $hashed_pass);
        
        if (mysqli_stmt_execute($stmt)) {
            // Verify the stored password
            $verify_sql = "SELECT password FROM users WHERE email = ?";
            $verify_stmt = mysqli_prepare($con, $verify_sql);
            mysqli_stmt_bind_param($verify_stmt, "s", $email);
            mysqli_stmt_execute($verify_stmt);
            $verify_result = mysqli_stmt_get_result($verify_stmt);
            $stored_data = mysqli_fetch_assoc($verify_result);
            
            if (password_verify($pass, $stored_data['password'])) {
                echo "✅ User registered successfully! Your password was verified. <a href='login.php'>Login here</a>";
            } else {
                echo "⚠️ User registered but password verification failed. Please contact support.";
            }
        } else {
            echo "❌ Error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body bgcolor="#699fceff">
<style>
.register-container {
    max-width: 400px;
    margin: 60px auto; /* increased top/bottom space (was 20px) */
    padding: 20px;
    background: linear-gradient(145deg, #4ad4eaff, #ffffff);
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border-radius: 10px;
}

h3 {
    color: #000000ff;
    text-align: center;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}

input:focus {
    border-color: #4a90e2;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    background: #4a90e2;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.3s ease;
}

button:hover {
    background: #357abd;
}
</style>

<div class="register-container">
    <h3>User Registration</h3>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>
