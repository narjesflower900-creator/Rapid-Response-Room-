<?php
session_start(); 
include("db.php");

// Redirect if already logged in
if(isset($_SESSION['username'])) {
    if($_SESSION['type'] == 'admin') {
        header("Location: main.php");
    } else {
        header("Location: page1.php");
    }
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){ // Handle login form submission
    $username = mysqli_real_escape_string($conn, $_POST['username']); // Sanitize username input
    $password = $_POST['password'];

    // Use correct table name 'user' (not 'users')
    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    
    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Check password (plain text or hashed)
        if($password == $row['password'] || password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['Idus'];
            $_SESSION['type'] = $row['type']; // 'admin' or 'user'
            $_SESSION['user'] = $row; // Store full user data for profile
            
            if($row['type'] == 'admin'){
                header("Location: main.php");
            } else {
                header("Location: page1.php");
            }
            exit();
        } else {
            $_SESSION["error"] = "Invalid password!";
        }
    } else {
        $_SESSION["error"] = "Username not found!";
    }
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #ffffff;
            --text-muted: #57606f;
            --primary-blue: #4378db;
            --success-bg: #e8f5e9;
            --success-text: #1b5e20;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background: url('bg.jpeg') no-repeat center center fixed;
            background-size: cover; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #1d3557;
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
            margin: 0 15px;
            font-size: 0.9rem;
        }

        .login-card {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            color: #254d8e;
        }

        .msg-box {
            padding: 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .error-msg { background: #ffe3e3; color: #e63946; }
        .success-msg { background: var(--success-bg); color: var(--success-text); }

        .welcome-text h1 { font-size: 1.6rem; letter-spacing: 1px; margin-bottom: 5px; }
        .welcome-text p { color: #6c757d; font-size: 0.9rem; margin-bottom: 30px; }

        .input-group { position: relative; margin-bottom: 20px; text-align: left; }
        .input-group input {
            width: 100%;
            padding: 12px 10px 12px 40px;
            border: none;
            border-bottom: 1px solid #dee2e6;
            outline: none;
            font-size: 0.95rem;
            transition: border-color 0.3s;
        }
        .input-group input:focus { border-bottom: 1px solid var(--primary-blue); }
        .input-group .icon { position: absolute; left: 5px; top: 12px; opacity: 0.5; }

        .login-btn {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
            display: block;
            text-decoration: none;
        }

        .login-btn:hover { background-color: #254d8e; transform: translateY(-2px); }

        .register-link {
            background-color: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            margin-top: 15px;
        }

        .register-link:hover { background-color: var(--primary-blue); color: white; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="main.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="register.php">Register</a>
        <a href="login.php" style="color: #3498db;">Login</a>
    </nav>

    <div class="login-card">
        <div class="card-header">
            <img src="logo.png" alt="Logo" style="width: 24px; height: 24px;">
            <h2 style="font-weight: 400; font-size: 1.1rem;">Dashboard Login</h2>
        </div>

        <?php if(isset($_SESSION["error"])): ?>
            <div class="msg-box error-msg">
                <?= htmlspecialchars($_SESSION["error"]); unset($_SESSION["error"]); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION["register"])): ?>
            <div class="msg-box success-msg">
                <?= htmlspecialchars($_SESSION["register"]); unset($_SESSION["register"]); ?>
            </div>
        <?php endif; ?>

        <div class="welcome-text">
            <h1>WELCOME BACK</h1>
            <p>Give your best report today!</p>
        </div>

        <form action="login.php" method="POST">
            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="login-btn">
                ➜ Login to My Account
            </button>

            <a href="register.php" class="login-btn register-link">
                ➜ Create New Account
            </a>
        </form>
    </div>

</body>
</html>