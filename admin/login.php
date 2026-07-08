<?php
session_start();
require_once '../api/config.php';
$db = getDB();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $stmt = $db->prepare("SELECT * FROM users WHERE email=? AND password=? AND role='admin'");
    $stmt->execute([$email, $pass]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['admin'] = $admin['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f0e8df, #f4dde4);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
            color: #a85870;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #a85870;
            box-shadow: 0 0 5px rgba(168,88,112,0.3);
        }

        button {
            width: 100%;
            padding: 10px;
            background: #a85870;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        button:hover {
            background: #8e465c;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #c9748c;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">Admin Panel</div>
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input name="email" placeholder="Enter Email" required>
        <input name="password" type="password" placeholder="Enter Password" required>

        <button type="submit">Login</button>
    </form>

</div>

</body>
</html>