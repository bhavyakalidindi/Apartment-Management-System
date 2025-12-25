<?php
session_start();
if($_SESSION['role'] != "employee"){ header("Location: ../login.php"); exit(); }
include "../config.php";

// Mark complaint as resolved
if(isset($_GET['resolve'])){
    $id = $_GET['resolve'];
    mysqli_query($conn, "UPDATE complaints SET status='Resolved' WHERE id=$id");
    header("Location: my_tasks.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Tasks</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>My Tasks (Assigned Complaints)</h2>

<table class="table table-bordered bg-white">
    <tr>
        <th>ID</th>
        <th>Tenant</th>
        <th>Complaint</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM complaints");

    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['tenant']}</td>
                <td>{$row['message']}</td>
                <td>{$row['status']}</td>
                <td>";

        if($row['status'] == "Pending"){
            echo "<a href='my_tasks.php?resolve={$row['id']}' 
                  class='btn btn-success btn-sm'>Resolve</a>";
        } else {
            echo "<span class='badge bg-success'>Resolved</span>";
        }

        echo "</td></tr>";
    }
    ?>
</table>

<a href="dashboard.php" class="btn btn-primary mt-3">Back</a>

</div>
</body>
</html>
