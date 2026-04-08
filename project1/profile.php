<?php
session_start();
include ("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        :root {
            --primary-light: #e3f2fd; 
            --danger-light: #ffebee;  
            --success-light: #e8f5e9; 
            --logout-red: #e53935;
            --logout-hover: #c62828;
            --text-main: #2c3e50;
            --text-muted: #57606f;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            /* Background Image Logic */
            background: url('bg.jpeg') no-repeat center center fixed;
            background-size: cover; 
            margin: 0;
            padding-bottom: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        nav {
            width: 100%;
            background: var(--white);
            padding: 15px 0;
            display: flex;
            justify-content: center;
            gap: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }

        nav a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 700;
        }

        .profile-container {
            background: var(--white);
            width: 75%;
            max-width: 400px;
            border-radius: 40px; 
            max-height: 650px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid #eee;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary-light), var(--danger-light), var(--success-light));
            height: 120px;
            position: relative;
        }

        .profile-content {
            padding: 40px;
            padding-top: 60px;
            position: relative;
            text-align: center;
        }

        .avatar-placeholder {
            width: 100px;
            height: 100px;
            background: #eee;
            border: 6px solid var(--white);
            border-radius: 50%;
            position: absolute;
            top: -55px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #bbb;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .profile-content h2 {
            margin: 0;
            color: var(--text-main);
            font-size: 1.8rem;
            font-weight: 800;
        }

        .info-grid {
            text-align: left;
            margin-top: 40px;
            border-top: 2px solid var(--primary-light);
            padding-top: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 18px;
            font-size: 1.05rem;
        }

        .info-label {
            color: var(--text-muted);
            font-weight: 800;
            flex: 1;
        }

        .info-value {
            color: var(--text-main);
            font-weight: 700;
            text-align: right;
            flex: 2;
        }

        .address-row {
            flex-direction: column;
            text-align: left;
        }

        .address-row .info-value {
            text-align: left;
            margin-top: 8px;
            background: #fafafa;
            padding: 12px;
            border-radius: 15px;
            border: 1px solid #f0f0f0;
        }

        .btn-logout {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            background-color: var(--logout-red);
            color: white;
            border-radius: 20px; 
            text-decoration: none;
            font-weight: 800;
            text-align: center;
            transition: background 0.3s, transform 0.2s;
            box-sizing: border-box;
        }

        .btn-logout:hover {
            background-color: var(--logout-hover);
            transform: translateY(-1px);
        }

        .msg-box {
            margin-top: 20px;
            padding: 15px;
            border-radius: 20px;
            font-weight: 700;
            text-align: center;
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="main.php" >Dashboard</a>
        <a href="profile.php" style="color: #3498db;">Profile</a>
        <a href="register.php" >Register</a>
        <a href="login.php">Login</a>
    </nav>

    <div class="profile-container">
        <div class="profile-header"></div>
        
        <div class="profile-content">
            <div class="avatar-placeholder">👤</div>
        
          <h2><?=($_SESSION["user"]["username"] ?? '') ?></h2>

            <div class="info-grid">
                <div class="info-row">
                    <span class="info-label">Username</span>
                    <span class="info-value">@<?= ($_SESSION["user"]["username"] ?? '') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?= ($_SESSION["user"]["email"] ?? '') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-value"><?= ($_SESSION["user"]["phone"] ?? '') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Blood Type</span>
                    <span class="info-value"><?= ($_SESSION["user"]["bloodtype"] ?? '') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender</span>
                    <span class="info-value"><?= ($_SESSION["user"]["gender"] ?? '') ?></span>
                </div>
                <div class="info-row ">
                    <span class="info-label">Address</span>
                    <span class="info-value"><?= ($_SESSION["user"]["address"] ?? '') ?></span>
                    
                </div>
            </div>

            <a href="logout.php" class="btn-logout">Logout</a>

            <?php if(isset($_SESSION["error"])): ?>
                <div class="msg-box" style="background: var(--danger-light); color: #b71c1c;">
                    <?= $_SESSION["error"]; unset($_SESSION["error"]); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION["success"])): ?>
                <div class="msg-box" style="background: var(--success-light); color: #1b5e20;">
                    <?= $_SESSION["success"]; unset($_SESSION["success"]); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>