<?php
session_start();
if($_SESSION['role'] != "owner"){ header("Location: ../login.php"); exit(); }
include "../config.php";

$owner = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
<title>My Tenants</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>My Tenants</h2>

<table class="table table-bordered bg-white">
    <tr>
        <th>ID</th>
        <th>Tenant Name</th>
        <th>Room No</th>
    </tr>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM tenant WHERE owner_username='$owner'");
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['tenant_name']}</td>
                <td>{$row['room_no']}</td>
              </tr>";
    }
    ?>
</table>

<a href="dashboard.php" class="btn btn-primary">Back</a>

</div>
</body>
</html>
