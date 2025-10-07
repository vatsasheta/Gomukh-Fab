<?php
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validateUsername($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

function validatePassword($password) {
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/[0-9]/', $password);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function logSecurityEvent($event_type, $description, $severity = 'INFO') {
    $log_file = 'security_audit.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user = $_SESSION['username'] ?? 'Anonymous';
    
    $log_entry = "[{$timestamp}] [{$severity}] {$event_type} - User: {$user}, IP: {$ip} - {$description}\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function checkSessionTimeout($timeout = 1800) {
    if (isset($_SESSION['last_activity'])) {
        $elapsed = time() - $_SESSION['last_activity'];
        if ($elapsed > $timeout) {
            session_unset();
            session_destroy();
            return false;
        }
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function checkRateLimit($identifier, $max_attempts = 5, $timeframe = 300) {
    $rate_file = 'rate_limit.txt';
    
    if (!file_exists($rate_file)) {
        file_put_contents($rate_file, '');
    }
    
    $attempts = [];
    if (file_exists($rate_file)) {
        $lines = file($rate_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            list($stored_id, $timestamp) = explode('|', $line);
            if ($stored_id === $identifier && (time() - $timestamp) < $timeframe) {
                $attempts[] = $timestamp;
            }
        }
    }
    
    if (count($attempts) >= $max_attempts) {
        return false;
    }
    
    file_put_contents($rate_file, $identifier . '|' . time() . "\n", FILE_APPEND | LOCK_EX);
    return true;
}

function cleanRateLimitFile($timeframe = 300) {
    $rate_file = 'rate_limit.txt';
    
    if (!file_exists($rate_file)) return;
    
    $lines = file($rate_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $current_time = time();
    $new_content = '';
    
    foreach ($lines as $line) {
        list($id, $timestamp) = explode('|', $line);
        if (($current_time - $timestamp) < $timeframe) {
            $new_content .= $line . "\n";
        }
    }
    
    file_put_contents($rate_file, $new_content, LOCK_EX);
}

function escapeSQLString($conn, $string) {
    if ($conn && is_object($conn)) {
        return mysqli_real_escape_string($conn, $string);
    }
    return addslashes($string);
}

function validateFileUpload($file, $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'], $max_size = 5242880) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File too large'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    return ['success' => true, 'extension' => $ext];
}

function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

function checkUserRole($required_role = 'Vatsa') {
    if (!isset($_SESSION['username'])) {
        return false;
    }
    
    if ($required_role === 'Vatsa') {
        return $_SESSION['username'] === 'Vatsa';
    }
    
    return true;
}

function secureRedirect($url) {
    $allowed_domains = ['localhost', $_SERVER['HTTP_HOST']];
    $parsed = parse_url($url);
    
    if (isset($parsed['host']) && !in_array($parsed['host'], $allowed_domains)) {
        $url = 'index.php';
    }
    
    header("Location: $url");
    exit();
}
?>