<?php
session_start();
require_once 'security.php';

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rpassword = $_POST['rpassword'] ?? '';

    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (!validateUsername($username)) {
        $errors[] = "Username must be 3-20 characters, alphanumeric only";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!validateEmail($email)) {
        $errors[] = "Invalid email format";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (!validatePassword($password)) {
        $errors[] = "Password must be at least 8 characters with uppercase, lowercase, and number";
    }

    if ($password !== $rpassword) {
        $errors[] = "Passwords do not match";
    }

    if (empty($errors)) {
        $users_file = "users.txt";

        if (file_exists($users_file)) {
            $users = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($users as $user_line) {
                $fields = explode(",", trim($user_line));
                
                if (count($fields) >= 2) {
                    $existing_username = trim($fields[0]);
                    $existing_email = trim($fields[1]);
                
                    if ($email === $existing_email) {
                        $errors[] = "An account with this email already exists";
                        break;
                    }
                    if ($username === $existing_username) {
                        $errors[] = "This username is already taken";
                        break;
                    }
                }
            }
        }

        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $userData = $username . "," . $email . "," . $hashedPassword . "\n";

            if (file_put_contents($users_file, $userData, FILE_APPEND | LOCK_EX) !== false) {
                $success = true;
                logSecurityEvent('REGISTRATION', "New user registered: $username", 'INFO');
                header("refresh:2;url=login.php");
            } else {
                $errors[] = "Failed to save user data";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Gomukh Fab</title>
    <link rel="stylesheet" href="Register.css">
    <style>
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .error-message ul {
            margin: 0;
            padding-left: 20px;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
        .password-strength {
            height: 5px;
            background-color: #e0e0e0;
            border-radius: 3px;
            margin-top: 5px;
            margin-bottom: 10px;
        }
        .password-strength-bar {
            height: 100%;
            border-radius: 3px;
            transition: all 0.3s;
        }
        .strength-weak { background-color: #dc3545; width: 33%; }
        .strength-medium { background-color: #ffc107; width: 66%; }
        .strength-strong { background-color: #28a745; width: 100%; }
        .password-hints {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body class="login-register">
    <div class="register-cont">
        <h1>Create Account</h1>
        <h2>Join Gomukh Fab</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message">
                <strong>Registration Successful!</strong><br>
                Welcome, <?php echo htmlspecialchars($username); ?>!<br>
                <small>Redirecting to login page...</small>
            </div>
        <?php else: ?>
            <form method="POST" id="registerForm">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" 
                       placeholder="Choose a username (3-20 characters)" 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                       required>
                
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" 
                       placeholder="your.email@example.com" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                       required>
                
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" 
                       placeholder="Create a strong password" required>
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
                <div class="password-hints" id="passwordHints">
                    Password must contain: 8+ characters, uppercase, lowercase, and number
                </div>
                
                <label for="rpassword">Confirm Password:</label>
                <input type="password" id="rpassword" name="rpassword" 
                       placeholder="Re-enter your password" required>
                
                <button type="submit" class="register-button">Create Account</button>
            </form>
            
            <div class="login-prompt">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        <?php endif; ?>
    </div>
    
    <footer>
        <div class="footer-cont">
            <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const hintsDiv = document.getElementById('passwordHints');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            const hints = [];
            
            if (password.length >= 8) strength++;
            else hints.push('8+ characters');
            
            if (/[A-Z]/.test(password)) strength++;
            else hints.push('uppercase');
            
            if (/[a-z]/.test(password)) strength++;
            else hints.push('lowercase');
            
            if (/[0-9]/.test(password)) strength++;
            else hints.push('number');
            
            strengthBar.className = 'password-strength-bar';
            if (strength <= 1) strengthBar.classList.add('strength-weak');
            else if (strength <= 3) strengthBar.classList.add('strength-medium');
            else strengthBar.classList.add('strength-strong');
            
            if (hints.length > 0) {
                hintsDiv.textContent = 'Needs: ' + hints.join(', ');
                hintsDiv.style.color = '#dc3545';
            } else {
                hintsDiv.textContent = 'Strong password!';
                hintsDiv.style.color = '#28a745';
            }
        });
    </script>
</body>
</html>