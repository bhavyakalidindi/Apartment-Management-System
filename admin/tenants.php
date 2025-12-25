<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../admin_login.php");
    exit();
}
include "../config.php";

// ADD TENANT
if(isset($_POST['add'])){
    $username = $_POST['username'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $room = $_POST['room'];
    $owner = $_POST['owner'];

    mysqli_query(
        $conn,
        "INSERT INTO tenant (username, tenant_name, password, room_no, owner_username)
         VALUES ('$username', '$name', '$password', '$room', '$owner')"
    );
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tenants</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Tenants</h2>

<!-- ADD TENANT FORM -->
<form method="POST" class="border p-3 bg-white rounded mb-4">

    <input type="text" name="username"
           placeholder="Tenant Username"
           class="form-control mb-2" required>

    <input type="text" name="name"
           placeholder="Tenant Name"
           class="form-control mb-2" required>

    <input type="password" name="password"
           placeholder="Password"
           class="form-control mb-2" required>

    <input type="text" name="room"
           placeholder="Room Number"
           class="form-control mb-2" required>

    <input type="text" name="owner"
           placeholder="Owner Username"
           class="form-control mb-2" required>

    <button class="btn btn-success" name="add">Add Tenant</button>
</form>

<!-- TENANTS TABLE -->
<table class="table table-bordered bg-white">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Name</th>
        <th>Room No</th>
        <th>Owner</th>
        <th>Password</th>
    </tr>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM tenant");
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['tenant_name']}</td>
                <td>{$row['room_no']}</td>
                <td>{$row['owner_username']}</td>
                <td>{$row['password']}</td>
              </tr>";
    }
    ?>
</table>

<a href="dashboard.php" class="btn btn-primary">Back</a>

</div>
</body>
</html>
