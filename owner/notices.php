<?php
session_start();
if($_SESSION['role'] != "owner"){ header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<title>Notices</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Notices</h2>

<div class="alert alert-info">
    🏢 Monthly Maintenance Due on 5th of Every Month.
</div>

<div class="alert alert-warning">
    🚧 Water Tank Cleaning on Sunday, 10 AM – 12 PM.
</div>

<div class="alert alert-success">
    🙌 Thank you for keeping the apartment clean!
</div>

<a href="dashboard.php" class="btn btn-primary mt-3">Back</a>

</div>
</body>
</html>
