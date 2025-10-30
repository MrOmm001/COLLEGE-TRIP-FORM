<?php


session_start();
if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit();
}




$server = "localhost";
$username = "root";
$password = "" ;
$database = "trip"; // use the 'trip' database

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission and insert into trip table
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Basic sanitization
    $name = mysqli_real_escape_string($con, $_POST['name'] ?? '');
    $age = mysqli_real_escape_string($con, $_POST['age'] ?? '');
    $gender = mysqli_real_escape_string($con, $_POST['gender'] ?? '');
    $email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
    $phone = mysqli_real_escape_string($con, $_POST['phone'] ?? '');
    $desc = mysqli_real_escape_string($con, $_POST['desc'] ?? ''); // matches textarea name in the form

    $sql = "INSERT INTO `trip` (`name`,`age`,`gender`,`email`,`phone`,`other`,`dt`)
     VALUES ('$name','$age','$gender','$email','$phone','$desc', current_timestamp())";

    if ($con->query($sql) === TRUE) {
        $message = "Thanks — your form was submitted successfully.";
    } else {
        $message = "Error inserting record: " . $con->error;
    }

}





?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wealcome To Travel Form</title>
    <link rel="stylesheet" href="style.css">
   
   <style>
    body {
      background-image: url('AA1JrxsK[1].jpg'); /* local image file */
      background-size: cover;      /* fill the screen */
      background-repeat: no-repeat;/* don’t repeat */
      background-position: center; /* center the image */
      height: 100vh;               /* full screen height */
      margin: 0;
      color: white;
      text-align: center;
      font-family: Arial, sans-serif;
    }

    .content {
      position: relative;
      top: 40%;
    }
    </style>

</head>
<body>
    <div class="container">
        <h3 style="color: green; font-size: 20px;">Welcome To Nimapada Auto College US Trip Form</h3>
        <p style="color: black;">Enter your details and submit this form to conform your participation in the trip </p>
        
        
        <?php if (isset($message)): ?>
            <p class="submitMsg"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <h3 style="color: lightyellow">Welcome, <?php echo $_SESSION['username']; ?>!</h3>
        <a href="logout.php" style="color: red;">Logout</a>

        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter your name" style="background-color: rgba(255, 255, 255, 0.5);">
            <input type="text" name="age" id="age" placeholder="Enter your Age" style="background-color: rgba(255, 255, 255, 0.5);">
            <input type="text" name="gender" id="gender" placeholder="Enter your gender" style="background-color: rgba(255, 255, 255, 0.5);">
            <input type="email" name="email" id="email" placeholder="Enter your email" style="background-color: rgba(255, 255, 255, 0.5);">
            <input type="tel" name="phone" id="phone" placeholder="Enter your phone" style="background-color: rgba(255, 255, 255, 0.5);">
            <textarea name="desc" id="desc" cols="30" rows="10" placeholder="Enter any other information here" style="background-color: rgba(255, 255, 255, 0.5);"></textarea>
            <button type="submit" class="btn">Submit</button> 
        </form>
    </div>
        <script src="index.js"></script>
</body>
</html>
