<?php
session_start();
if($_SESSION['role'] != "tenant"){ header("Location: ../login.php"); exit(); }
include "../config.php";

$user = $_SESSION['user'];
$tenant = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tenant WHERE username='$user'"));
$tid = $tenant['id'];

$res = mysqli_query($conn, "SELECT * FROM parking WHERE tenant_id='$tid'");
$slot = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Parking Slot</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>My Parking Slot</h2>

<?php if($slot){ ?>
<div class="alert alert-success">
    Your Parking Slot: <b><?php echo $slot['slot_no']; ?></b>
</div>
<?php } else { ?>
<div class="alert alert-danger">
    No parking slot assigned yet.
</div>
<?php } ?>

<a href="dashboard.php" class="btn btn-primary mt-3">Back</a>

</div>
</body>
</html>
