<?php
session_start();

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $log_entry = date('Y-m-d H:i:s') . " - LOGOUT: $username from " . $_SERVER['REMOTE_ADDR'] . "\n";
    file_put_contents("login_log.txt", $log_entry, FILE_APPEND | LOCK_EX);
}

$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
setcookie('remember_user', '', time() - 3600, "/", "", false, true);
setcookie('remember_token', '', time() - 3600, "/", "", false, true);

$cookies_to_clear = ['user_preference', 'last_visit', 'shopping_cart'];
foreach ($cookies_to_clear as $cookie) {
    if (isset($_COOKIE[$cookie])) {
        setcookie($cookie, '', time() - 3600, "/");
    }
}

session_destroy();

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

header("Location: login.php?logout=success");
exit;
?>