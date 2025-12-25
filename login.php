<?php
session_start();
include "config.php";

$selectedRole = isset($_GET['role']) ? $_GET['role'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    background: linear-gradient(135deg, #4bb4ff, #2f6fed, #4b2fdd);
    display: flex;
    justify-content: center;
    align-items: center;
}
.login-box {
    width: 350px;
    background: rgba(255,255,255,0.15);
    padding: 30px;
    border-radius: 15px;
    backdrop-filter: blur(12px);
    color: white;
}
.form-control {
    background: rgba(255,255,255,0.25);
    border: none;
    color: white;
}
::placeholder { color: #eee; }
.btn-login {
    width: 100%;
    height: 45px;
    background: white;
    color: #2f6fed;
    font-weight: 600;
}
</style>
</head>

<body>

<div class="login-box">
    <h3 class="text-center mb-4">User Login</h3>

    <form method="POST">

        <input type="text" name="username" class="form-control mb-3"
               placeholder="Username" required>

        <input type="password" name="password" class="form-control mb-3"
               placeholder="Password" required>

        <select name="role" class="form-control mb-4">
            <option value="owner" <?php if($selectedRole=="owner") echo "selected"; ?>>Owner</option>
            <option value="tenant" <?php if($selectedRole=="tenant") echo "selected"; ?>>Tenant</option>
            <option value="employee" <?php if($selectedRole=="employee") echo "selected"; ?>>Employee</option>
        </select>

        <button class="btn btn-login" name="login">Login</button>
    </form>
</div>

</body>
</html>

<?php
if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];
    $r = $_POST['role'];

    $sql = "SELECT * FROM $r WHERE username='$u' AND password='$p' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) == 1){

        $_SESSION['user'] = $u;
        $_SESSION['role'] = $r;

        header("Location: $r/dashboard.php");
        exit();
    }
    else{
        echo "<script>alert('❌ Invalid User Credentials');</script>";
    }
}
?>
