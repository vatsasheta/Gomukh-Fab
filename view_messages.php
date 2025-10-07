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

function getMessages() {
    $file = "contact_messages.txt";
    if (!file_exists($file)) return [];
    
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $messages = [];
    
    foreach ($lines as $index => $line) {
        $data = explode(",", $line);
        if (count($data) >= 6) {
            $messages[] = [
                'id' => $index + 1,
                'created_at' => $data[0],
                'name' => $data[1],
                'email' => $data[2],
                'message' => str_replace(['\\n', '\\,'], ["\n", ","], $data[3]),
                'ip_address' => $data[4] ?? 'Unknown',
                'status' => $data[5] ?? 'new'
            ];
        }
    }
    
    return array_reverse($messages); 
}

$messages = getMessages();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages | Gomukh Fab Admin</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        main { padding: 40px; min-height: 600px; color: var(--text-color); background-color: var(--bg-color); }
        .admin-container { max-width: 1200px; margin: 0 auto; background: var(--card-bg); padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px var(--shadow); }
        .message-card { background: var(--bg-color); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .message-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); }
        .message-meta { font-size: 14px; color: var(--text-color); opacity: 0.7; }
        .message-content { line-height: 1.6; margin: 15px 0; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .status-new { background: #fff3cd; color: #856404; }
        .status-read { background: #d4edda; color: #155724; }
        .status-replied { background: #d1ecf1; color: #0c5460; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-item { background: var(--bg-color); padding: 15px; border-radius: 6px; text-align: center; flex: 1; border: 1px solid var(--border-color); }
        .stat-number { font-size: 24px; font-weight: bold; color: #007bff; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div id="navbar">
        <nav>
            <div class="navbar1"><a href="index.php">Home</a></div>
            <div class="navbar1"><a href="admin_dashboard.php">Admin Panel</a></div>
            <div class="navbar1"><a href="student_manager.php">Students</a></div>
            <div class="navbar1"><a href="event_manager.php">Events</a></div>
            <div class="navbar1"><a href="logout.php">Logout</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    
    <main>
        <div class="admin-container">
            <h2>Contact Messages Management (Practical 9)</h2>
            <p>View and manage customer inquiries and contact form submissions</p>
            
            <div class="stats">
                <?php
                $total = count($messages);
                $new_count = count(array_filter($messages, function($m) { return ($m['status'] ?? 'new') === 'new'; }));
                $read_count = count(array_filter($messages, function($m) { return ($m['status'] ?? 'new') === 'read'; }));
                $replied_count = count(array_filter($messages, function($m) { return ($m['status'] ?? 'new') === 'replied'; }));
                ?>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div>Total Messages</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $new_count; ?></div>
                    <div>New</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $read_count; ?></div>
                    <div>Read</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $replied_count; ?></div>
                    <div>Replied</div>
                </div>
            </div>
            
            <?php if (empty($messages)): ?>
                <p>No contact messages found. Messages will appear here when customers use the contact form.</p>
            <?php else: ?>
                <?php foreach ($messages as $message): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div>
                                <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                <span class="message-meta">
                                    (<?php echo htmlspecialchars($message['email']); ?>)
                                </span>
                            </div>
                            <div>
                                <span class="status-badge status-<?php echo $message['status'] ?? 'new'; ?>">
                                    <?php echo strtoupper($message['status'] ?? 'new'); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="message-meta">
                            <strong>Date:</strong> <?php echo htmlspecialchars($message['created_at']); ?> | 
                            <strong>IP:</strong> <?php echo htmlspecialchars($message['ip_address'] ?? 'Unknown'); ?> |
                            <strong>Message ID:</strong> <?php echo $message['id']; ?>
                        </div>
                        
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                        </div>
                        
                        <div>
                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: Your inquiry to Gomukh Fab&body=Dear <?php echo htmlspecialchars($message['name']); ?>,%0D%0A%0D%0AThank you for contacting Gomukh Fab.%0D%0A%0D%0ABest regards,%0D%0AGomukh Fab Team" 
                               class="btn btn-primary">Reply via Email</a>
                            
                            <a href="tel:<?php echo htmlspecialchars($message['phone'] ?? ''); ?>" 
                               class="btn btn-info" 
                               <?php echo empty($message['phone']) ? 'style="display:none;"' : ''; ?>>
                               Call Customer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <h4>Message Management Tips</h4>
                <ul>
                    <li>Reply to new messages within 24 hours for best customer service</li>
                    <li>Use the email reply button to respond directly from your email client</li>
                    <li>Messages are automatically logged with timestamp and IP for security</li>
                    <li>All customer data is handled according to privacy regulations</li>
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
        
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        });
    </script>
</body>
</html>