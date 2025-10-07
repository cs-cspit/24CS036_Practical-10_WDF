<?php
session_start();

// Optional session timeout (5 min)
$timeout_duration = 300;

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Session timeout check
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}

$_SESSION['last_activity'] = time(); // update last activity
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
body { font-family: Arial; background: #f0f2f5; padding: 50px; }
.container { background: #fff; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align: center; }
a { display: inline-block; margin-top: 20px; text-decoration: none; color: #fff; background: #3498db; padding: 10px 20px; border-radius: 5px; }
a:hover { background: #2980b9; }
</style>
</head>
<body>
<div class="container">
<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p>This is your protected dashboard.</p>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
