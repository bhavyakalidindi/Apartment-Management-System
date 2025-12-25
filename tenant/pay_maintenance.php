<?php
session_start();
if($_SESSION['role'] != "tenant"){ header("Location: ../login.php"); exit(); }
include "../config.php";

if(isset($_POST['pay'])){
    $tenant = $_SESSION['user'];
    mysqli_query($conn, "INSERT INTO maintenance(tenant, amount, status)
                         VALUES('$tenant', '1000', 'Paid')");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Pay Maintenance</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Maintenance Payment</h2>

<form method="POST" class="border p-4 bg-white rounded">
    <p>Monthly Maintenance Fee: <b>₹1000</b></p>
    <button class="btn btn-success" name="pay">Pay Now</button>
</form>

<a href="dashboard.php" class="btn btn-primary mt-3">Back</a>

</div>
</body>
</html>
