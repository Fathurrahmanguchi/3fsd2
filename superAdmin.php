<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'super admin') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: linear-gradient(135deg, #56ab2f, #a8e063);
            color: white;
            text-align: center;
            margin-top: 15%;
        }
        h1 { font-size: 36px; }
        p { font-size: 20px; }
        a {
            color: white;
            text-decoration: none;
            border: 2px solid white;
            padding: 8px 16px;
            border-radius: 6px;
            transition: 0.3s;
        }
        a:hover { background: white; color: #56ab2f; }
    </style>
</head>
<body>
    <h1>Welcome to Super Admin Page</h1>
    <p>This is the Super Admin Dashboard.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
