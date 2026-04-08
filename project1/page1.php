<?php
session_start();
include("db.php");

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// If user is admin, redirect to main.php
if (isset($_SESSION['type']) && $_SESSION['type'] == 'admin') {
    header("Location: main.php");
    exit();
}

// Fetch emergency contacts for users to see
// FIXED: Changed 'emergency_side' to 'emergency side' (with space and backticks)
$sql_emergency = "SELECT * FROM `emergency side`";
$result_emergency = $conn->query($sql_emergency);

// Fetch user's own requests
$user_id = $_SESSION['user_id'];
// FIXED: Changed 'emergency_side' to 'emergency side' and 'Id_emergency' to 'Idemergancy'
$sql_requests = "SELECT r.*, e.Name as emergency_name  
                 FROM request r 
                 LEFT JOIN `emergency side` e ON r.Idemergancy = e.Id 
                 WHERE r.Iduser = $user_id 
                 ORDER BY r.Idr DESC";
$result_requests = $conn->query($sql_requests);

// Handle new request submission
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_request'])) {
    $emergency_id = mysqli_real_escape_string($conn, $_POST['emergency_id']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    
    $sql = "INSERT INTO request (Iduser, Idemergancy, Address, Discription, Proirity, Statuse) 
            VALUES ('$user_id', '$emergency_id', '$address', '$description', '$priority', 'pending')";
    
    if($conn->query($sql)) {
        $_SESSION['message'] = "Request submitted successfully!";
    } else {
        $_SESSION['error'] = "Error submitting request: " . $conn->error;
    }
    header("Location: page1.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Emergency System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #4378db;
            --white: #ffffff;
            --text-main: #1d3557;
            --text-muted: #57606f;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background: url('bg.jpeg') no-repeat center center fixed;
            background-size: cover; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-main);
        }

        nav {
            width: 100%;
            background: var(--white);
            padding: 15px 0;
            display: flex;
            justify-content: center;
            gap: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }

        nav a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        nav a:hover { color: var(--primary-blue); }

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 1000px;
            margin-bottom: 30px;
        }

        h2 { margin-bottom: 20px; font-weight: 600; }
        h3 { margin: 20px 0 10px 0; color: var(--primary-blue); }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--primary-blue);
            color: white;
        }

        tr:hover { background-color: #f8f9fa; }

        .btn-logout {
            background: #e63946;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-submit {
            background: var(--primary-blue);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-submit:hover { background: #254d8e; }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }

        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .message.success { background: #e8f5e9; color: #1b5e20; }
        .message.error { background: #ffebee; color: #c62828; }

        .status-pending { color: #f39c12; font-weight: 600; }
        .status-approved { color: #27ae60; font-weight: 600; }
        .status-rejected { color: #e74c3c; font-weight: 600; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="main.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </nav>

    <div class="container">
        <h2>Welcome, <?= ($_SESSION['username']) ?>!</h2>
        <p>Report emergencies and view your request status.</p>

        <?php if(isset($_SESSION['message'])): ?> 
            <div class="message success"><?= htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="message error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?> 
    </div>

    <!-- Submit Request Form -->
    <div class="container">
        <h3>📢 Submit Emergency Request</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Emergency Type:</label>
                <select name="emergency_id" required>
                    <option value="">Choose Emergency Type</option>
                    <option value="">security threats</option>
                    <option value="">hazardous material releases</option>
                    <option value="">Fire</option>
                    <option value="">Public Health Crises</option>
                    <?php
                    if($result_emergency && $result_emergency->num_rows > 0) {
                        while($row = $result_emergency->fetch_assoc()) {
                            echo "<option value='" . $row['Id'] . "'>" . htmlspecialchars($row['Name']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Location Address:</label>
                <input type="text" name="address" placeholder="Enter the address where help is needed" required>
            </div>
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="3" placeholder="Describe the emergency situation" required></textarea>
            </div>
            <div class="form-group">
                <label>Priority:</label>
                <select name="priority" required>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
            <button type="submit" name="submit_request" class="btn-submit">🚨 Submit Request</button>
        </form>
    </div>

    <!-- User's Request History -->
    <div class="container">
        <h3>📋 My Request History</h3>
        <?php if($result_requests && $result_requests->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Emergency Type</th>
                        <th>Address</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_requests->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['Idr'] ?></td>
                            <td><?= ($row['emergency_name'] ?? '') ?></td> 
                            <td><?= ($row['Address']) ?></td>
                            <td><?= ($row['Discription']) ?></td>
                            <td><?= (($row['Proirity'])) ?></td>
                            <td class="status-<?= $row['Statuse'] ?>"><?= (($row['Statuse'])) ?></td>
                        </tr>
                    <?php endwhile; ?> 
                </tbody>
            </table>
        <?php else: ?>
            <p>No requests submitted yet. Use the form above to submit your first request.</p>
        <?php endif; ?>
    </div>

    <div class="container" style="text-align: center;">
        <a href="logout.php" class="btn-logout">🚪 Logout</a>
    </div>

</body>
</html>
<?php $conn->close(); ?>