<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "owner"){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Owner Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

<style>
body {
    font-family: 'Poppins';
    background: linear-gradient(135deg,#2f6fed,#4bb4ff,#4b2fdd);
    color:white;
    height:100vh;
}
.card-box {
    width:260px;height:180px;border-radius:20px;
    background:rgba(255,255,255,0.15);backdrop-filter:blur(12px);
    text-decoration:none;color:white;font-size:20px;font-weight:600;
    display:flex;justify-content:center;align-items:center;flex-direction:column;
    border:1px solid rgba(255,255,255,0.3);transition:.3s;
}
.card-box:hover { transform:scale(1.05);background:rgba(255,255,255,0.22); }
</style>
</head>

<body>

<h2 class="text-center mt-4">Welcome, <?php echo $_SESSION['user']; ?> (Owner)</h2>

<div class="container mt-5">
    <div class="row g-4 justify-content-center">

        <div class="col-md-3 col-6">
            <a href="add_tenant.php" class="card-box">
                ➕ Add Tenant
            </a>
        </div>

        <div class="col-md-3 col-6">
            <a href="my_tenants.php" class="card-box">
                👨‍👩‍👦 My Tenants
            </a>
        </div>

        <div class="col-md-3 col-6">
            <a href="notices.php" class="card-box">
                📢 Notices
            </a>
        </div>

    </div>
</div>

</body>
</html>
