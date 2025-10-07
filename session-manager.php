<?php
session_start();

define('SESSION_TIMEOUT', 1800);
define('ADMIN_EMAILS', ['admin@gomukhfab.com', 'owner@gomukhfab.com']);

function writeLog($message) {
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $message\n";
    file_put_contents('activity.log', $logEntry, FILE_APPEND);
}

function isLoggedIn() {
    return isset($_SESSION['user_email']) && isset($_SESSION['login_time']);
}

function checkSessionTimeout() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $currentTime = time();
    $lastActivity = $_SESSION['last_activity'] ?? $_SESSION['login_time'];
    
    if (($currentTime - $lastActivity) > SESSION_TIMEOUT) {
        $email = $_SESSION['user_email'];
        writeLog("SESSION EXPIRED: $email session timed out");
        
        session_unset();
        session_destroy();
        return false;
    }
    
    $_SESSION['last_activity'] = $currentTime;
    return true;
}

function requireLogin() {
    if (!checkSessionTimeout()) {
        header('Location: login.php?expired=1');
        exit();
    }
}

function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $email = $_SESSION['user_email'];
    return in_array($email, ADMIN_EMAILS);
}

function requireAdmin() {
    requireLogin(); 
    
    if (!isAdmin()) {
        writeLog("ACCESS DENIED: " . $_SESSION['user_email'] . " tried to access admin area");
        header('Location: index.php?error=access_denied');
        exit();
    }
}
function getSessionInfo() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $currentTime = time();
    $lastActivity = $_SESSION['last_activity'] ?? $_SESSION['login_time'];
    $timeLeft = SESSION_TIMEOUT - ($currentTime - $lastActivity);
    $minutesLeft = max(0, floor($timeLeft / 60));
    
    return [
        'username' => $_SESSION['username'] ?? 'User',
        'email' => $_SESSION['user_email'],
        'login_time' => date('Y-m-d H:i:s', $_SESSION['login_time']),
        'last_activity' => date('Y-m-d H:i:s', $lastActivity),
        'minutes_left' => $minutesLeft,
        'is_admin' => isAdmin()
    ];
}

function getUserActivities($email, $limit = 10) {
    $activities = [];
    
    if (file_exists('activity.log')) {
        $logs = file('activity.log', FILE_IGNORE_NEW_LINES);
        
        foreach (array_reverse($logs) as $log) {
            if (empty($log)) continue;
            
            if (strpos($log, $email) !== false) {
                $activities[] = $log;
                
                if (count($activities) >= $limit) {
                    break;
                }
            }
        }
    }
    
    return $activities;
}

function cleanExpiredTokens() {
    if (file_exists('remember_tokens.txt')) {
        $tokens = file('remember_tokens.txt', FILE_IGNORE_NEW_LINES);
        $validTokens = [];
        $currentTime = time();
        
        foreach ($tokens as $tokenLine) {
            if (!empty($tokenLine)) {
                $tokenData = explode(',', $tokenLine);
                if (count($tokenData) >= 3) {
                    $expires = $tokenData[2];
                    
                    if ($currentTime < $expires) {
                        $validTokens[] = $tokenLine;
                    }
                }
            }
        }
        
        file_put_contents('remember_tokens.txt', implode("\n", $validTokens) . "\n");
    }
}

if (rand(1, 100) == 1) {
    cleanExpiredTokens();
}
?>