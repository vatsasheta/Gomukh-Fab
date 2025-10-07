<?php
session_start();

function checkAdminSession() {
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: login.php");
        exit;
    }
    
    if ($_SESSION['username'] !== 'Vatsa') {
        die("Access Denied. Admin access required.");
    }
    
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        session_destroy();
        header("Location: login.php?expired=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

checkAdminSession();

$log_files = [
    'login_log.txt' => 'Login Activities',
    'admin_log.txt' => 'Admin Actions',
    'activity_log.txt' => 'System Activities',
    'database_log.txt' => 'Database Operations'
];

$selected_log = $_GET['log'] ?? 'login_log.txt';
if (!array_key_exists($selected_log, $log_files)) {
    $selected_log = 'login_log.txt';
}

function getLogEntries($file, $limit = 100) {
    if (!file_exists($file)) {
        return [];
    }
    
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $entries = array_slice(array_reverse($lines), 0, $limit);
    
    return array_map(function($line) {
        return [
            'timestamp' => substr($line, 0, 19),
            'content' => $line
        ];
    }, $entries);
}

function getSecurityStats() {
    $stats = [
        'successful_logins' => 0,
        'failed_logins' => 0,
        'logout_events' => 0,
        'admin_actions' => 0,
        'recent_ips' => []
    ];
    
    foreach ($log_files = ['login_log.txt', 'admin_log.txt', 'activity_log.txt'] as $file) {
        if (file_exists($file)) {
            $lines = file($file, FILE_IGNORE_NEW_LINES);
            
            foreach ($lines as $line) {
                if (strpos($line, 'LOGIN SUCCESS') !== false) {
                    $stats['successful_logins']++;
                } elseif (strpos($line, 'LOGIN FAILED') !== false) {
                    $stats['failed_logins']++;
                } elseif (strpos($line, 'LOGOUT') !== false) {
                    $stats['logout_events']++;
                } elseif (strpos($line, 'ADMIN') !== false) {
                    $stats['admin_actions']++;
                }
                
                if (preg_match('/from\s+(\d+\.\d+\.\d+\.\d+)/', $line, $matches)) {
                    $ip = $matches[1];
                    if (!in_array($ip, $stats['recent_ips'])) {
                        $stats['recent_ips'][] = $ip;
                    }
                }
            }
        }
    }
    
    $stats['recent_ips'] = array_slice($stats['recent_ips'], -10);
    
    return $stats;
}

$log_entries = getLogEntries($selected_log);
$security_stats = getSecurityStats();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Security Logs | Gomukh Fab Admin</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        main { padding: 40px; min-height: 600px; color: var(--text-color); background-color: var(--bg-color); }
        .admin-container { max-width: 1200px; margin: 0 auto; background: var(--card-bg); padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px var(--shadow); }
        .log-selector { margin-bottom: 30px; }
        .log-selector select { padding: 10px; border: 1px solid var(--border-color); border-radius: 4px; margin-right: 10px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: var(--bg-color); padding: 15px; border-radius: 6px; text-align: center; border: 1px solid var(--border-color); }
        .stat-number { font-size: 20px; font-weight: bold; color: #dc3545; }
        .stat-label { font-size: 12px; margin-top: 5px; }
        .log-container { background: var(--bg-color); border: 1px solid var(--border-color); border-radius: 6px; max-height: 500px; overflow-y: auto; }
        .log-entry { padding: 10px; border-bottom: 1px solid var(--border-color); font-family: monospace; font-size: 13px; }
        .log-entry:last-child { border-bottom: none; }
        .log-entry:hover { background: rgba(0,0,0,0.05); }
        .log-timestamp { color: #666; margin-right: 10px; }
        .log-success { color: #28a745; }
        .log-error { color: #dc3545; }
        .log-info { color: #007bff; }
        .ip-list { background: var(--bg-color); border: 1px solid var(--border-color); border-radius: 6px; padding: 15px; margin-top: 20px; }
        .ip-item { display: inline-block; background: #e9ecef; padding: 4px 8px; margin: 2px; border-radius: 12px; font-size: 12px; }
        .btn { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; color: white; text-decoration: none; display: inline-block; margin: 0 5px; }
        .btn-primary { background: #007bff; }
        .btn-danger { background: #dc3545; }
        .btn-info { background: #17a2b8; }
    </style>
</head>
<body>
    <div id="navbar">
        <nav>
            <div class="navbar1"><a href="index.php">Home</a></div>
            <div class="navbar1"><a href="admin_dashboard.php">Admin Panel</a></div>
            <div class="navbar1"><a href="view_messages.php">Messages</a></div>
            <div class="navbar1"><a href="student_manager.php">Students</a></div>
            <div class="navbar1"><a href="logout.php">Logout</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    
    <main>
        <div class="admin-container">
            <h2>Security Logs & Audit Trail (Practical 13)</h2>
            <p>Monitor system security events, login attempts, and administrative actions</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $security_stats['successful_logins']; ?></div>
                    <div class="stat-label">Successful Logins</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $security_stats['failed_logins']; ?></div>
                    <div class="stat-label">Failed Attempts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $security_stats['logout_events']; ?></div>
                    <div class="stat-label">Logout Events</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $security_stats['admin_actions']; ?></div>
                    <div class="stat-label">Admin Actions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($security_stats['recent_ips']); ?></div>
                    <div class="stat-label">Unique IPs</div>
                </div>
            </div>
            
            <div class="log-selector">
                <select onchange="location.href='security_logs.php?log=' + this.value">
                    <?php foreach ($log_files as $file => $name): ?>
                        <option value="<?php echo $file; ?>" <?php echo $selected_log === $file ? 'selected' : ''; ?>>
                            <?php echo $name; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <a href="?log=<?php echo $selected_log; ?>" class="btn btn-primary">Refresh</a>
                <a href="#" class="btn btn-info" onclick="downloadLog('<?php echo $selected_log; ?>')">Download</a>
            </div>
            
            <div class="log-container">
                <h3><?php echo $log_files[$selected_log]; ?> (<?php echo count($log_entries); ?> entries)</h3>
                
                <?php if (empty($log_entries)): ?>
                    <div class="log-entry">No log entries found. Activity will be recorded here as users interact with the system.</div>
                <?php else: ?>
                    <?php foreach ($log_entries as $entry): ?>
                        <div class="log-entry <?php 
                            if (strpos($entry['content'], 'SUCCESS') !== false) echo 'log-success';
                            elseif (strpos($entry['content'], 'FAILED') !== false || strpos($entry['content'], 'ERROR') !== false) echo 'log-error';
                            else echo 'log-info';
                        ?>">
                            <span class="log-timestamp">[<?php echo $entry['timestamp']; ?>]</span>
                            <?php echo htmlspecialchars($entry['content']); ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($security_stats['recent_ips'])): ?>
                <div class="ip-list">
                    <h4>Recent IP Addresses</h4>
                    <?php foreach ($security_stats['recent_ips'] as $ip): ?>
                        <span class="ip-item"><?php echo htmlspecialchars($ip); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <h4>Security Monitoring Features</h4>
                <ul>
                    <li><strong>Login Tracking:</strong> All login attempts (successful and failed) are logged with timestamps and IP addresses</li>
                    <li><strong>Admin Activity:</strong> All administrative actions are recorded for accountability</li>
                    <li><strong>Session Management:</strong> User sessions are automatically tracked and expired for security</li>
                    <li><strong>Input Validation:</strong> All user inputs are sanitized and validated to prevent attacks</li>
                    <li><strong>File Security:</strong> All data files are protected with proper file locking mechanisms</li>
                </ul>
            </div>
        </div>
    </main>
    
    <script>
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        }
        
        function downloadLog(logFile) {
            window.open('download_log.php?file=' + logFile, '_blank');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        });
    </script>
</body>
</html>