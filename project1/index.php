<?php
session_start();
//include("db.php");
echo "<h1 style='font-size: 80px; position: absolute; top: 40%; left: 40%; transform: translate(-20%, -20%);'>Welcome!!</h1>
      
      <h1><br><br><br><br>Stay safe and report emergencies promptly.</h1>";

	  
?>


<!Doctype html>
<html>
	<style>
		
		body {

           background: url('bg.jpeg') no-repeat center center fixed;
           background-size: cover; 
           height: 100vh;
           display: flex;
           align-items: center;
           justify-content: center;
           color: #1d3557;
    }
    
           /* From Uiverse.io by alexmaracinaru */ 
.cta {
  position: relative;
  margin: auto;
  padding: 12px 18px;
  transition: all 0.2s ease;
  border: none;
  background: none;
  cursor: pointer;
}

.cta:before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  display: block;
  border-radius: 50px;
  background: #b1dae7;
  width: 45px;
  height: 45px;
  transition: all 0.3s ease;
}

.cta span {
  position: relative;
  font-family: "Ubuntu", sans-serif;
  font-size: 18px;
  font-weight: 700;
  letter-spacing: 0.05em;
  color: #234567;
}

.cta svg {
  position: relative;
  top: 0;
  margin-left: 10px;
  fill: none;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke: #234567;
  stroke-width: 2;
  transform: translateX(-5px);
  transition: all 0.3s ease;
}

.cta:hover:before {
  width: 100%;
  background: #b1dae7;
}

.cta:hover svg {
  transform: translateX(0);
}

.cta:active {
  transform: scale(0.95);
}


	</style>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Emergency Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Ubuntu:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #ffffff;
            --text-muted: #57606f;
            --primary-blue: #4378db;
            --cta-bg: #b1dae7;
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

        /* Shared Navigation */
        nav {
            width: 100%;
            background: var(--white);
            padding: 15px 0;
            display: flex;
            justify-content: center;
            gap: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            position: fixed; /* Keep nav at top */
            top: 0;
            z-index: 1000;
        }

        nav a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* Hero Content */
        .hero-section {
            text-align: center;
            margin-top: 15vh; /* Space for fixed nav */
            padding: 20px;
        }

        .hero-section h1.welcome {
            font-size: 80px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1d3557;
        }

        .hero-section h2.subtext {
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 40px;
            color: #457b9d;
        }

        /* CTA Button Styling */
        .cta {
            position: relative;
            margin: auto;
            padding: 12px 18px;
            transition: all 0.2s ease;
            border: none;
            background: none;
            cursor: pointer;
        }

        .cta:before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            display: block;
            border-radius: 50px;
            background: var(--cta-bg);
            width: 45px;
            height: 45px;
            transition: all 0.3s ease;
        }

        .cta span {
            position: relative;
            font-family: "Ubuntu", sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #234567;
        }

        .cta svg {
            position: relative;
            top: 1px;
            margin-left: 10px;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke: #234567;
            stroke-width: 2;
            transform: translateX(-5px);
            transition: all 0.3s ease;
        }

        .cta:hover:before {
            width: 100%;
            background: var(--cta-bg);
        }

        .cta:hover svg {
            transform: translateX(0);
        }

        .cta:active {
            transform: scale(0.95);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1.welcome { font-size: 50px; }
            .hero-section h2.subtext { font-size: 1.1rem; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.php" style="color: #3498db;">Home</a>
        <a href="main.php" >Dashboard</a>
        <a href="profile.php" >Profile</a>
        <a href="register.php" >Register</a>
        <a href="login.php">Login</a>
    </nav>

<section>
<button class="cta">
  <span><a href="login.php" style="text-decoration: none; color: inherit;">Login</a></span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</button>
</section>
</html>

