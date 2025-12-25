<?php
session_start();
if($_SESSION['role'] != "owner"){ header("Location: ../login.php"); exit(); }
include "../config.php";

if(isset($_POST['add'])){
    $tname = $_POST['tname'];
    $room = $_POST['room'];
    $owner = $_SESSION['user'];

    mysqli_query($conn, "INSERT INTO tenant(tenant_name, room_no, owner_username) 
                         VALUES('$tname','$room','$owner')");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Tenant</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Add Tenant</h2>

<form method="POST" class="border p-4 bg-white rounded mb-4">
    <input type="text" name="tname" placeholder="Tenant Name" class="form-control mb-3" required>
    <input type="text" name="room" placeholder="Room Number" class="form-control mb-3" required>
    <button class="btn btn-success" name="add">Add Tenant</button>
</form>

<a href="dashboard.php" class="btn btn-primary">Back</a>

</div>
</body>
</html>
