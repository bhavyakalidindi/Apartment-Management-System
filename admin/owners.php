<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../admin_login.php");
    exit();
}
include "../config.php";

/* ADD OWNER */
if(isset($_POST['add'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $room = $_POST['room'];

    mysqli_query(
        $conn,
        "INSERT INTO owner (username, password, room_no)
         VALUES ('$username', '$password', '$room')"
    );
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Owners</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Owners</h2>

<!-- ADD OWNER FORM -->
<form method="POST" class="border p-3 bg-white rounded mb-4">
    <input type="text" name="username" placeholder="Owner Username"
           class="form-control mb-2" required>

    <input type="password" name="password" placeholder="Password"
           class="form-control mb-2" required>

    <input type="text" name="room" placeholder="Room Number"
           class="form-control mb-2" required>

    <button class="btn btn-success" name="add">Add Owner</button>
</form>

<!-- OWNERS TABLE -->
<table class="table table-bordered bg-white">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Room No</th>
        <th>Password</th>
    </tr>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM owner");
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['room_no']}</td>
                <td>{$row['password']}</td>
              </tr>";
    }
    ?>
</table>

<a href="dashboard.php" class="btn btn-primary">Back</a>

</div>
</body>
</html>
