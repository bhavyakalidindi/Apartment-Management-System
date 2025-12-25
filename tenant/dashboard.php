<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "tenant"){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tenant Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

<style>
body {
    font-family: 'Poppins';
    background: linear-gradient(135deg,#4b2fdd,#2f6fed,#4bb4ff);
    height: 100vh;
    color: white;
}
.card-box {
    width:250px;height:180px;border-radius:20px;
    background:rgba(255,255,255,0.15);backdrop-filter:blur(12px);
    display:flex;justify-content:center;align-items:center;
    flex-direction:column;text-decoration:none;color:white;
    font-size:20px;font-weight:600;border:1px solid rgba(255,255,255,0.3);
    transition: .3s;
}
.card-box:hover { transform: scale(1.05); background: rgba(255,255,255,0.25); }
</style>
</head>

<body>

<h2 class="text-center mt-4">Welcome, <?php echo $_SESSION['user']; ?> (Tenant)</h2>

<div class="container mt-5">
    <div class="row g-4 justify-content-center">

        <div class="col-md-3 col-6">
            <a href="my_parking.php" class="card-box">🅿 My Parking</a>
        </div>

        <div class="col-md-3 col-6">
            <a href="raise_complaint.php" class="card-box">⚠ Raise Complaint</a>
        </div>

        <div class="col-md-3 col-6">
            <a href="pay_maintenance.php" class="card-box">💳 Pay Maintenance</a>
        </div>

    </div>
</div>

</body>
</html>
