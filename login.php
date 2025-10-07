<?php
session_start();
require_once 'security.php';  

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit;
}

$remembered_user = '';
if (isset($_COOKIE['remember_user'])) {
    $remembered_user = base64_decode($_COOKIE['remember_user']);
}

$error_message = '';
$success_message = '';

if (isset($_GET['logout'])) {
    $success_message = "You have been successfully logged out.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_id = sanitizeInput($_POST['login_id'] ?? ''); 
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    if (!checkRateLimit($ip_address)) {
        $error_message = "Too many login attempts. Try again in 5 minutes.";
    } else {
        $users_file = "users.txt";
        $login_successful = false;
        
        if (file_exists($users_file)) {
            $users = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            foreach ($users as $user_line) {
                $user_data = explode(",", trim($user_line));
                if (count($user_data) < 3) continue;
                
                list($username, $email, $hashedPassword) = $user_data;
                
                if ($login_id === $username || $login_id === $email) {
                    if (password_verify($password, $hashedPassword)) {
                        $login_successful = true;
                        
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $username;
                        $_SESSION['email'] = $email;
                        $_SESSION['login_time'] = time();
                        $_SESSION['last_activity'] = time();
                        
                        if ($remember_me) {
                            $expires = time() + (86400 * 30);
                            setcookie('remember_user', base64_encode($login_id), $expires, "/", "", false, true);
                        }
                        
                        $log_entry = date('Y-m-d H:i:s') . " - LOGIN SUCCESS: $username from $ip_address\n";
                        file_put_contents("login_log.txt", $log_entry, FILE_APPEND | LOCK_EX);
                        
                        header("Location: index.php");
                        exit;
                    }
                }
            }
        }
        
        if (!$login_successful) {
            $error_message = "Invalid username/email or password.";
            $log_entry = date('Y-m-d H:i:s') . " - LOGIN FAILED: $login_id from $ip_address\n";
            file_put_contents("login_log.txt", $log_entry, FILE_APPEND | LOCK_EX);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Gomukh Fab</title>
    <link rel="stylesheet" href="Register.css">
    <style>
        .register-cont { margin-top: 100px; }
        .register-button { background-color: #28a745; }
        .register-button:hover { background-color: #1e7e34; }
        .error-message {
            color: #dc3545;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .success-message {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .remember-me input {
            width: auto;
            margin-right: 8px;
            margin-bottom: 0;
        }
        .remember-me label {
            margin-bottom: 0;
            font-weight: normal;
        }
    </style>
</head>
<body class="login-register">
    <div class="register-cont">
        <h1>Login to Gomukh Fab</h1>
        
        <?php if (!empty($remembered_user)): ?>
            <div class="success-message">
                Welcome back! We've pre-filled your login information.
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <label for="login_id">Username or Email:</label>
            <input type="text" id="login_id" name="login_id" 
                   placeholder="Enter username or email" 
                   value="<?php echo htmlspecialchars($remembered_user); ?>" 
                   required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" 
                   placeholder="Enter your password" required>
            
            <div class="remember-me">
                <input type="checkbox" id="remember_me" name="remember_me" 
                       <?php echo !empty($remembered_user) ? 'checked' : ''; ?>>
                <label for="remember_me">Remember me for 30 days</label>
            </div>
            
            <button type="submit" class="register-button">Login</button>
        </form>
        
        <div class="login-prompt">
            <a href="Register.php">Don't have an account? Register now</a>
        </div>
    </div>
    
    <footer>
        <div class="footer-cont">
            <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginField = document.getElementById('login_id');
            const passwordField = document.getElementById('password');
            
            if (loginField.value.trim() !== '') {
                passwordField.focus();
            }
        });
    </script>
</body>
</html>