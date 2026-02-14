<?php
session_start();
if(isset($_POST['login'])){
    if($_POST['username']=="admin" && $_POST['password']=="admin123"){
        $_SESSION['login']=true;
        header("Location: dashboard.php");
        exit;
    }
    $error="Username atau Password salah";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Monitoring</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    height:100vh;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
    
    /* Background Image */
    background: url('ahu.jpg') no-repeat center center/cover;
}

/* Overlay gelap */
.overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
}

/* Login Card */
.login-card{
    position:relative;
    width:350px;
    padding:30px;
    border-radius:15px;
    background:rgba(255,255,255,0.95);
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    text-align:center;
    z-index:1;
}

/* Logo */
.logo{
    height:60px;
    margin-bottom:10px;
}

/* Title */
.system-title{
    font-weight:bold;
    font-size:18px;
    margin-bottom:20px;
    color:#0d6efd;
}

/* Button */
.btn-login{
    font-weight:bold;
}
</style>
</head>

<body>

<div class="overlay"></div>

<div class="login-card">

    <!-- Logo -->
    <img src="mayora1.png" class="logo" alt="Logo">

    <!-- Header -->
    <div class="system-title">
        UTILITY MONITORING SYSTEM
    </div>

    <h5 class="mb-3">Login</h5>

    <form method="post">
        <input name="username" class="form-control mb-2" placeholder="Username" required>
        <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
        <button name="login" class="btn btn-primary w-100 btn-login">Login</button>
    </form>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger mt-3 p-2">
            <?= $error ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
