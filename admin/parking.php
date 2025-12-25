<?php
session_start();
if($_SESSION['role'] != "admin"){ header("Location: ../admin_login.php"); exit(); }
include "../config.php";

if(isset($_POST['assign'])){
    $tenant = $_POST['tenant'];
    $slot = $_POST['slot'];
    mysqli_query($conn, "INSERT INTO parking(tenant_id, slot_no) VALUES('$tenant', '$slot')");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Parking Slots</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Parking Slot Allocation</h2>

<form method="POST" class="border p-3 bg-white rounded mb-4">
    <select name="tenant" class="form-control mb-2">
        <?php
        $t = mysqli_query($conn, "SELECT * FROM tenant");
        while($row = mysqli_fetch_assoc($t)){
            echo "<option value='{$row['id']}'>{$row['tenant_name']}</option>";
        }
        ?>
    </select>

    <input type="text" name="slot" placeholder="Slot Number" class="form-control mb-2" required>

    <button class="btn btn-success" name="assign">Assign Slot</button>
</form>

<a href="dashboard.php" class="btn btn-primary">Back</a>

</div>
</body>
</html>
