<?php
require_once __DIR__ . '/../src/config/db.php';

// Initialize error message variable
$error_message = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if username and password are set in the POST request
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Get form data
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Query the database for the admin using the 'username' column
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check if the user exists and the password matches
        if ($user && $password === $user['password_hash']) {
            // Start session and store user info
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];  // Store role as admin
            header('Location: dashboard.php');  // Redirect to dashboard
            exit;
        } else {
            // Show error if credentials are invalid
            $error_message = "Invalid username or password!";
        }
    } else {
        $error_message = "Please enter both username and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fitness Journey with Mim
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://via.placeholder.com/1500') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            color: #1a648fff;
            text-align: center;
            margin-top: 10px;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .login-container {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            padding: 40px;
            max-width: 400px;
            margin: 50px auto;
            color: #fff;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-container input {
            margin-bottom: 10px;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            background-color: #0f5751ff;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .btn-login:hover {
            background-color: #218838;
        }

        .error-message {
            color: red;
            font-size: 14px;
            text-align: center;
        }

        .welcome-message {
            text-align: center;
            color :rgba(3, 60, 57, 0.8);
            font-size: 30px;
            margin-bottom: 10px;
        }

        .footer {
            position: absolute;
            bottom: 0px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: small;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Logo and Heading -->
  
<div class="logo">
    <img src="logo.png" alt="Fitness Journey Logo" style="max-width: 100px; height: auto;">
</div>

    <div class="welcome-message">
        <h1><b>Fitness Journey with Mim</b></h1>
    
    </div>

    <div class="login-container">
        <h2>Admin Login</h2>

        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <?= $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

    <div class="footer">
        <p>&copy; 2025 Fitness Journey with Mim. All Rights Reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
