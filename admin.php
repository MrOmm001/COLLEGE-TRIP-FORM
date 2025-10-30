<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$server = "localhost";
$username = "root";
$password = "";
$database = "trip"; // use the 'trip' database created by database.sql

$con = mysqli_connect($server, $username, $password, $database);
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$result = mysqli_query($con, "SELECT * FROM trip");
if (!$result) {
    die("Query error: " . mysqli_error($con) . ". Make sure the `trip` table exists in the '" . $database . "' database.");
}
?>

<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
<h3>Welcome Admin, <?php echo $_SESSION['username']; ?>!</h3>
<a href="logout.php">Logout</a>

<h4>All Trip Submissions:</h4>
<table border="1" cellpadding="5">
    <tr>
        <th>S.No</th><th>Name</th><th>Age</th><th>Gender</th><th>Email</th><th>Phone</th><th>Other</th><th>Date</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['sno'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['age'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['other'] ?></td>
        <td><?= $row['dt'] ?></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
