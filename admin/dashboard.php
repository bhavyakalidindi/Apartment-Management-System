<?php
session_start();
if($_SESSION['role'] != "admin"){ header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        height: 100vh;
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        background-size: 400% 400%;
        animation: gradientFlow 12s ease infinite;
        color: white;
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 0%; }
        50% { background-position: 100% 100%; }
        100% { background-position: 0% 0%; }
    }

    h2 {
        font-weight: 600;
        text-align: center;
        margin-top: 40px;
        margin-bottom: 40px;
        text-shadow: 0px 3px 10px rgba(0,0,0,0.3);
    }

    .dash-card {
        width: 260px;
        height: 200px;

        border-radius: 18px;
        backdrop-filter: blur(12px);
        background: rgba(255,255,255,0.12);

        border: 1px solid rgba(255,255,255,0.35);
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        color: white;
        text-decoration: none;

        transition: 0.35s ease-in-out;
    }

    .dash-card i {
        font-size: 45px;
        margin-bottom: 15px;
        opacity: 0.9;
    }

    .dash-card:hover {
        transform: translateY(-10px) scale(1.05);
        background: rgba(255,255,255,0.22);
        border-color: #fff;
        box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    }

    .logout-btn {
        display: block;
        width: 180px;
        margin: 40px auto;
    }
</style>
</head>

<body>

<h2>Admin Dashboard</h2>

<div class="container">
    <div class="row g-4 justify-content-center">

        <div class="col-md-3 col-6">
            <a href="owners.php" class="dash-card">
                <i class="fa-solid fa-users"></i>
                Manage Owners
            </a>
        </div>

        <div class="col-md-3 col-6">
            <a href="tenants.php" class="dash-card">
                <i class="fa-solid fa-user-group"></i>
                Manage Tenants
            </a>
        </div>

        <div class="col-md-3 col-6">
            <a href="parking.php" class="dash-card">
                <i class="fa-solid fa-square-parking"></i>
                Parking Slots
            </a>
        </div>

        <div class="col-md-3 col-6">
            <a href="complaints.php" class="dash-card">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Complaints
            </a>
        </div>

    </div>

    <a href="../terminate.php" class="btn btn-danger logout-btn">Logout</a>
</div>

</body>
</html>
