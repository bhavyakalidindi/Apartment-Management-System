<?php
session_start();
if($_SESSION['role'] != "employee"){ header("Location: ../login.php"); exit(); }
include "../config.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>All Complaints</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>All Complaints</h2>

<table class="table table-bordered bg-white">
    <tr>
        <th>ID</th>
        <th>Tenant</th>
        <th>Message</th>
        <th>Status</th>
    </tr>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM complaints");

    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['tenant']}</td>
                <td>{$row['message']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }
    ?>
</table>

<a href="dashboard.php" class="btn btn-primary mt-3">Back</a>

</div>
</body>
</html>
