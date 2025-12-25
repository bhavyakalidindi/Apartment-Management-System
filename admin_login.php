<?php
session_start();
include "config.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$u' AND password='$p' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) == 1){
        $_SESSION['user'] = $u;
        $_SESSION['role'] = "admin";
        header("Location: Admin/dashboard.php");
        exit();
    } else {
        echo "<script>alert('❌ Invalid Admin Credentials');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    background: linear-gradient(135deg, #1f1c2c, #928dab);
    display: flex;
    justify-content: center;
    align-items: center;
}
.login-box {
    width: 350px;
    background: rgba(255,255,255,0.12);
    padding: 30px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}
.login-box h3 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}
.form-control {
    background: rgba(255,255,255,0.25);
    border: none;
    color: white;
}
::placeholder { color: #eee; }
.btn-login {
    height: 45px;
    width: 100%;
    background: white;
    color: #1f1c2c;
    font-weight: 600;
}
</style>
</head>

<body>

<div class="login-box">
    <h3>Admin Login</h3>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-3" placeholder="Admin Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Admin Password" required>

        <button class="btn btn-login" name="login">Login</button>
    </form>
</div>

</body>
</html>
