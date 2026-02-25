<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            margin-top: 0;
            color: #333;
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }
        .info-item {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .logout-btn {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Dashboard</h2>
        
        <div class="info-box">
            <div class="info-item">
                <span class="label">Session Data:</span>
            </div>
            <div class="info-item">
                Name: <?php echo $_SESSION['name']; ?>
            </div>
            <div class="info-item">
                Email: <?php echo $_SESSION['email']; ?>
            </div>
        </div>
        
        <div class="info-box">
            <div class="info-item">
                <span class="label">Cookie Data:</span>
            </div>
            <div class="info-item">
                <?php
                if (isset($_COOKIE['username'])) {
                    echo "Username: " . $_COOKIE['username'];
                } else {
                    echo "No cookie found";
                }
                ?>
            </div>
        </div>
        
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>