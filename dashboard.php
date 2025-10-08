<?php
session_start();

$timeout_duration = 5;

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

// Check for inactivity
if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: index.html?timeout=1");
    exit();
}

$_SESSION['last_activity'] = time(); // update activity time
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<style>

/* Dashboard Specific Styles */
.dashboard-body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #3A1C71, #D76D77, #FFAF7B); /* Same as login page */
    color: #fff;
    font-size: 16px;
    text-align: center;
}

.dashboard-container {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    padding: 40px;
    width: 600px;
    max-width: 90%;
    transition: transform 0.4s ease-in-out;
}

.dashboard-container h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.dashboard-container p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

.btn-logout {
    display: inline-block;
    padding: 12px 20px;
    background: #fff;
    color: #3A1C71;
    border: none;
    border-radius: 50px;
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.btn-logout:hover {
    background: #ffdb89;
    color: #3A1C71;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

</style>
<body class="dashboard-body">
    <div class="dashboard-container">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
        <p>This is your protected dashboard.</p>
        <a href="logout.php" class="btn btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</body>
</html>