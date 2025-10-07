<?php
session_start();

function checkAdminSession() {
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: login.php");
        exit;
    }
    
    if ($_SESSION['username'] !== 'Vatsa') {
        die("Access Denied. You must be logged in as 'admin' to access this dashboard.");
    }
    
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        session_destroy();
        header("Location: login.php?expired=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

checkAdminSession();

$users_file = "users.txt";

function get_all_users() {
    global $users_file;
    if (!file_exists($users_file)) return [];
    $lines = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $users = [];
    foreach ($lines as $line) {
        $user_data = explode(",", trim($line));
        if (count($user_data) >= 3) {
            list($username, $email, $hash) = $user_data;
            $users[] = ['username' => $username, 'email' => $email];
        }
    }
    return $users;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_username'])) {
    $delete_username = $_POST['delete_username'];
    
    if ($delete_username === 'Vatsa') {
        $error_msg = "Cannot delete the admin account!";
    } else {
        $lines = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $new_content = "";
        $deleted = false;
        foreach ($lines as $line) {
            $user_data = explode(",", trim($line));
            if (count($user_data) >= 3) {
                list($username, $email, $hash) = $user_data;
                if ($username !== $delete_username) {
                    $new_content .= $line . "\n";
                } else {
                    $deleted = true;
                }
            }
        }
        file_put_contents($users_file, $new_content, LOCK_EX);
        
        if ($deleted) {
            $success_msg = "User $delete_username deleted successfully!";
            
            $log_entry = date('Y-m-d H:i:s') . " - ADMIN DELETE USER: $delete_username by Vatsa\n";
            file_put_contents("admin_log.txt", $log_entry, FILE_APPEND | LOCK_EX);
        } else {
            $error_msg = "User not found.";
        }
    }
}

$current_users = get_all_users();

function getSystemStats() {
    $stats = [
        'total_users' => count(get_all_users()),
        'total_events' => 0,
        'total_messages' => 0,
        'total_students' => 0
    ];
    
    if (file_exists('events.txt')) {
        $events = file('events.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $stats['total_events'] = count($events);
    }
    
    if (file_exists('contact_messages.txt')) {
        $messages = file('contact_messages.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $stats['total_messages'] = count($messages);
    }
    
    if (file_exists('students.txt')) {
        $students = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $stats['total_students'] = count($students);
    }
    
    return $stats;
}

$stats = getSystemStats();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | Gomukh Fab</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        main { padding: 40px; min-height: 500px; color: var(--text-color); background-color: var(--bg-color); }
        .admin-container { max-width: 1000px; margin: 0 auto; background: var(--card-bg); padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px var(--shadow); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--bg-color); padding: 20px; border-radius: 8px; text-align: center; border: 1px solid var(--border-color); }
        .stat-number { font-size: 28px; font-weight: bold; color: #007bff; margin-bottom: 5px; }
        .stat-label { color: var(--text-color); font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid var(--border-color); padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; color: #333; }
        .delete-btn { background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .delete-btn:hover { background-color: #c82333; }
        .management-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .mgmt-link { background: #007bff; color: white; padding: 15px; text-decoration: none; border-radius: 8px; text-align: center; display: block; }
        .mgmt-link:hover { background: #0056b3; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div id="navbar">
        <nav>
            <div class="navbar1"><a href="index.php">Home</a></div>
            <div class="navbar1"><a href="event_manager.php">Manage Events</a></div>
            <div class="navbar1"><a href="student_manager.php">Manage Students</a></div>
            <div class="navbar1"><a href="view_messages.php">View Messages</a></div>
            <div class="navbar1"><a href="logout.php">Logout</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    <main>
        <div class="admin-container">
            <h2>Admin Dashboard - Gomukh Fab Management</h2>
            <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>! Complete system management for all practicals.</p>
            
            <?php if (isset($success_msg)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_msg)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_students']; ?></div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_events']; ?></div>
                    <div class="stat-label">Events</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_messages']; ?></div>
                    <div class="stat-label">Messages</div>
                </div>
            </div>
            
            <h3>Management Tools</h3>
            <div class="management-links">
                <a href="student_manager.php" class="mgmt-link">Student Management (P11)</a>
                <a href="event_manager.php" class="mgmt-link">Event Management (P12)</a>
                <a href="view_messages.php" class="mgmt-link">Message Management (P9)</a>
                <a href="security_logs.php" class="mgmt-link">Security Logs (P13)</a>
            </div>
            
            <h3>User Management (Practical 14) - Total Users: <?php echo count($current_users); ?></h3>
            <?php if (empty($current_users)): ?>
                <p>No users found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($current_users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo $user['username'] === 'Vatsa' ? 'Administrator' : 'Regular User'; ?></td>
                            <td>
                                <?php if ($user['username'] !== 'Vatsa'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="delete_username" value="<?php echo htmlspecialchars($user['username']); ?>">
                                        <button type="submit" class="delete-btn" 
                                                onclick="return confirm('Are you sure you want to delete user <?php echo htmlspecialchars($user['username']); ?>?');">
                                            Delete
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-style: italic;">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <h4>System Information</h4>
                <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
                <p><strong>Session ID:</strong> <?php echo substr(session_id(), 0, 12) . '...'; ?></p>
                <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION['login_time']); ?></p>
                <p><strong>Last Activity:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION['last_activity']); ?></p>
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
        document.addEventListener('DOMContentLoaded', function() {
          const savedTheme = localStorage.getItem('theme') || 'light';
          document.documentElement.setAttribute('data-theme', savedTheme);
        });
    </script>
</body>
</html>