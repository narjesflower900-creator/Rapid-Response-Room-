<?php
session_start();
require_once("db.php");

// Fetching data from 'emergency side' table
$sql = "SELECT * FROM `emergency side`";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Emergency Dashboard</title>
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

        /* Navigation Bar */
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

        /* Dashboard Container */
        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 900px;
            text-align: center;
            margin-bottom: 50px;
        }

        h2 { margin-bottom: 20px; font-weight: 600; }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--primary-blue);
            color: white;
            font-weight: 600;
        }

        tr:hover { background-color: #f8f9fa; }

        /* Buttons */
        .btn-edit {
            text-decoration: none;
            background: #e3f2fd;
            color: var(--primary-blue);
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-edit:hover { background: var(--primary-blue); color: white; }

        .btn-logout {
            background: #e63946;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover { background: #b91c1c; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="main.php" style="color: var(--primary-blue);">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </nav>

    <div class="dashboard-container">
        <h2>Admin Emergency Dashboard</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Emergency Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!$result) {
                    echo "<tr><td colspan='5' style='text-align:center; color:red;'>SQL Error: Check your table name!</td></tr>";
                } elseif ($result->num_rows > 0) {
                    // Loop through each emergency case
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Id']) . "</td>";
                        echo "<td><strong>" . htmlspecialchars($row['Name']) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row['Address']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                        echo "<td><a href='edit.php?Id=" . $row['Id'] . "' class='btn-edit'>✅ Edit Status</a> <a href='delete.php?Id=" . $row['Id'] . "' class='btn-edit' onclick='return confirm(\"Are you sure you want to delete this record?\");'>❌ Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    // If no records found
                    echo "<tr><td colspan='5' style='text-align:center;'>No records found</td></tr>";// Added a message for empty results
                }
                ?>
            </tbody>
        </table>

        <a href="logout.php" class="btn-logout">🚪 Logout</a>
    </div>

</body>
</html>
<?php $conn->close(); ?>