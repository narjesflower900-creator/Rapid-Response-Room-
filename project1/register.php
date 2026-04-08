<?php
session_start();
include("db.php");

// Redirect if already logged in
if(isset($_SESSION["user"])) {
    header("location:profile.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate required fields
    if(
        isset($_POST["username"]) && 
        isset($_POST["password"]) && 
        isset($_POST["email"]) &&
        isset($_POST["name"]) &&
        !empty($_POST["username"]) &&
        !empty($_POST["password"]) &&
        !empty($_POST["email"]) &&
        !empty($_POST["name"])
    )
    {
        // Get POST data
        $username = trim($_POST["username"]);
        $password = $_POST["password"];
        $email = trim($_POST["email"]);
        $name = trim($_POST["name"]);
        $address = isset($_POST["address"]) ? trim($_POST["address"]) : "";
        $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
        $bloodtype = isset($_POST["bloodtype"]) ? $_POST["bloodtype"] : "";
        $gender = isset($_POST["gender"]) ? $_POST["gender"] : "";
        
        // Validate email format
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION["errorreg"] = "Invalid email format!";
            header("location:register.php");
            exit();
        }
        
        // Validate password strength
        if(strlen($password) < 4) {
            $_SESSION["errorreg"] = "Password must be at least 4 characters long!";
            header("location:register.php");
            exit();
        }
        
        // Check if username already exists
        $sql = "SELECT * FROM user WHERE username = ?";
        $stmt1 = $conn->prepare($sql);
        
        if(!$stmt1) {
            $_SESSION["errorreg"] = "Database error: " . $conn->error;
            header("location:register.php");
            exit();
        }
        
        $stmt1->bind_param("s", $username);
        $stmt1->execute();
        $stmt1->store_result();
        
        if($stmt1->num_rows > 0){
            $_SESSION["erroruser"] = "Username '$username' already exists!";
            $stmt1->close();
            header("location:register.php");
            exit();
        }
        $stmt1->close();
        
        // Check if email already exists
        $sql = "SELECT * FROM user WHERE email = ?";
        $stmt_email = $conn->prepare($sql);
        
        if($stmt_email) {
            $stmt_email->bind_param("s", $email);
            $stmt_email->execute();
            $stmt_email->store_result();
            
            if($stmt_email->num_rows > 0){
                $_SESSION["errorreg"] = "Email '$email' is already registered!";
                $stmt_email->close();
                header("location:register.php");
                exit();
            }
            $stmt_email->close();
        }
        
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // IMPORTANT: Correct column order matching your database
        // Database columns: Idus, username, password, email, phone, bloodtype, address, gender
        // We're inserting into: username, password, email, phone, bloodtype, address, gender
        // Idus is AUTO_INCREMENT so we don't include it
        $sql = "INSERT INTO user (username, password, email, phone, bloodtype, address, gender) VALUES (?,?,?,?,?,?,?)";
        $stmt2 = $conn->prepare($sql);
        
        if(!$stmt2) {
            $_SESSION["errorreg"] = "Error preparing query: " . $conn->error;
            header("location:register.php");
            exit();
        }
        
        // Bind parameters in the SAME ORDER as the INSERT statement
        $stmt2->bind_param("sssssss", $username, $hashed_password, $email, $phone, $bloodtype, $address, $gender);
        
        if($stmt2->execute()){
            $_SESSION["register"] = "Registration successful! You can now login.";
            $stmt2->close();
            header("location:login.php");
            exit();
        }
        else{
            $_SESSION["errorreg"] = "Registration failed: " . $stmt2->error;
            $stmt2->close();
            header("location:register.php");
            exit();
        }
    }
    else{
        $_SESSION["errorreg"] = "Please fill in all required fields!";
        header("location:register.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #ffffff;
            --text-muted: #57606f;
            --primary-blue: #4378db;
            --error-bg: #ffe3e3;
            --error-text: #e63946;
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
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        nav a:hover {
            color: var(--primary-blue);
        }

        .login-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            width: 95%;
            max-width: 500px;
            margin-bottom: 40px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            color: #254d8e;
        }

        .welcome-text { text-align: center; margin-bottom: 25px; }
        .welcome-text h1 { font-size: 1.4rem; letter-spacing: 1px; margin-bottom: 5px; color: #1d3557; }

        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .input-group {
            position: relative;
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: none;
            border-bottom: 1px solid #dee2e6;
            outline: none;
            font-size: 0.9rem;
            transition: border-color 0.3s;
        }

        .input-group input:focus { border-bottom: 1px solid var(--primary-blue); }
        .input-group .icon { position: absolute; left: 5px; top: 10px; opacity: 0.5; }

        .choice-row {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }

        .choice-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 8px;
            display: block;
        }

        .grid-container { display: grid; gap: 6px; }
        .blood-grid { grid-template-columns: repeat(4, 1fr); }
        .gender-grid { grid-template-columns: 1fr 1fr; }

        .choice-box {
            font-size: 0.7rem;
            background: #f8f9fa;
            padding: 8px 4px;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            border: 1px solid #eee;
            display: block;
            transition: 0.2s;
        }

        .choice-box:hover { background: #eef2f7; border-color: var(--primary-blue); }
        
        .choice-box input {
            margin-right: 5px;
            cursor: pointer;
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }

        .register-btn:hover { background-color: #254d8e; }

        .footer-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-decoration: none;
        }
        
        .footer-link:hover {
            color: var(--primary-blue);
        }
        
        .error-message {
            background-color: var(--error-bg);
            color: var(--error-text);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: center;
        }
        
        .success-message {
            background-color: var(--success-bg);
            color: var(--success-text);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 20px;
            }
            .input-row, .choice-row { 
                grid-template-columns: 1fr; 
            }
            nav {
                gap: 15px;
            }
            nav a {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="main.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="register.php" style="color: #3498db;">Register</a>
        <a href="login.php">Login</a>
    </nav>

    <div class="login-card">
        <div class="card-header">
            <img src="logo.png" alt="Logo" style="width: 24px; height: 24px;">
            <h2 style="font-weight: 400; font-size: 1.1rem;">Create New Account</h2>
        </div>

        <div class="welcome-text">
            <h1>GET STARTED</h1>
        </div>
        
        <?php if(isset($_SESSION["errorreg"])): ?>
            <div class="error-message">
                <?= htmlspecialchars($_SESSION["errorreg"]); unset($_SESSION["errorreg"]); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION["erroruser"])): ?>
            <div class="error-message">
                <?= htmlspecialchars($_SESSION["erroruser"]); unset($_SESSION["erroruser"]); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION["register"])): ?>
            <div class="success-message">
                <?= htmlspecialchars($_SESSION["register"]); unset($_SESSION["register"]); ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="input-row">
                <div class="input-group">
                    <span class="icon">👤</span>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <span class="icon">🔒</span>
                    <input type="password" name="password" placeholder="Password (min 4 characters)" required>
                </div>
            </div>

            <div class="input-group">
                <span class="icon">📛</span>
                <input type="text" name="name" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <span class="icon">✉️</span>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="input-row">
                <div class="input-group">
                    <span class="icon">📍</span>
                    <input type="text" name="address" placeholder="Address">
                </div>
                <div class="input-group">
                    <span class="icon">📞</span>
                    <input type="text" name="phone" placeholder="Phone">
                </div>
            </div>

            <div class="choice-row">
                <div>
                    <span class="choice-label">Blood Type</span>
                    <div class="grid-container blood-grid">
                        <label class="choice-box"><input type="radio" name="bloodtype" value="A+" required> A+</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="A-"> A-</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="B+"> B+</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="B-"> B-</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="AB+"> AB+</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="AB-"> AB-</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="O+"> O+</label>
                        <label class="choice-box"><input type="radio" name="bloodtype" value="O-"> O-</label>
                    </div>
                </div>
           
                <div>
                    <span class="choice-label">Gender</span>
                    <div class="grid-container gender-grid">
                        <label class="choice-box"><input type="radio" name="gender" value="male" required> Male</label>
                        <label class="choice-box"><input type="radio" name="gender" value="female"> Female</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="register-btn">➜ Create My Account</button>
            
            <a href="login.php" class="footer-link">Already have an account? Login</a>
        </form>
    </div>

</body>
</html>