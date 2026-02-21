<?php
// portfolio.php - Protected portfolio page
require_once 'config.php';

// Check if user is logged in [citation:9]
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's portfolio data (customize this based on your needs)
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM portfolio WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$portfolio_data = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f4f4f4; }
        .navbar { background: #333; color: white; padding: 15px; margin-bottom: 30px; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; }
        .welcome { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .btn-logout { background: #dc3545; color: white; padding: 8px 15px; border: none; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="navbar">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="container">
        <h1>My Portfolio</h1>
        
        <div class="welcome">
            <h2>Welcome to your portfolio dashboard</h2>
            <p>This is your protected portfolio page. You can add your portfolio content here.</p>
        </div>
        
        <!-- Add your portfolio content here -->
        
    </div>
</body>
</html>