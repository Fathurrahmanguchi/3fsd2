<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    switch ($_SESSION['role']) {
        case 'user':
            header('Location: user.php');
            break;
        case 'admin':
            header('Location: admin.php');
            break;
        case 'super admin':
            header('Location: superAdmin.php');
            break;
    }
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // login sederhana: username & password harus sama
    if ($username === $password) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        // arahkan ke halaman sesuai role
        switch ($role) {
            case 'user':
                header('Location: user.php');
                exit;
            case 'admin':
                header('Location: admin.php');
                exit;
            case 'super admin':
                header('Location: superAdmin.php');
                exit;
            default:
                $error = "Role tidak valid.";
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi Role</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 12px;
            width: 320px;
            color: white;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-30px);}
            to {opacity: 1; transform: translateY(0);}
        }
        h2 { margin-bottom: 15px; }
        input, select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            outline: none;
            background: rgba(255,255,255,0.8);
            transition: 0.3s;
        }
        input:focus, select:focus { background: white; transform: scale(1.05); }
        input[type="submit"] {
            background: linear-gradient(135deg, #56ab2f, #a8e063);
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .error {
            background: rgba(255, 0, 0, 0.25);
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Multi Role</h2>
        <?php if ($error != "") echo "<div class='error'>$error</div>"; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
                <option value="super admin">Super Admin</option>
            </select><br>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
