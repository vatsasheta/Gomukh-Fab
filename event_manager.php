<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['username'] !== 'Vatsa') {
    die("Access Denied. You must be logged in as 'admin' to manage events.");
}

$events_file = "events.txt";

function get_events() {
    global $events_file;
    if (!file_exists($events_file)) return [];
    $lines = file($events_file, FILE_SKIP_EMPTY_LINES);
    $events = [];
    foreach ($lines as $line) {
        list($id, $title, $date, $desc) = explode("|", trim($line));
        $events[] = ['id' => $id, 'title' => $title, 'date' => $date, 'description' => $desc];
    }
    return $events;
}

function save_events($events) {
    global $events_file;
    $content = "";
    foreach ($events as $event) {
        $content .= implode("|", $event) . "\n";
    }
    file_put_contents($events_file, $content, LOCK_EX);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $events = get_events();

    if (isset($_POST['add_event'])) {

        $title = htmlspecialchars(trim($_POST['title']));
        $date = htmlspecialchars(trim($_POST['date']));
        $description = htmlspecialchars(trim($_POST['description']));

        $new_id = time(); 
        $new_event = [
            $new_id,
            $title,
            $date,
            $description
        ];
        $events[] = $new_event;
        echo "<p style='color:green;'>Event added successfully! (ID: $new_id)</p>";

    } elseif (isset($_POST['delete_id'])) {
        
        $delete_id = $_POST['delete_id'];
        $events = array_filter($events, function($event) use ($delete_id) {
            return $event['id'] != $delete_id;
        });
        echo "<p style='color:green;'>Event deleted successfully! (ID: $delete_id)</p>";
    }
    
    save_events($events);
}

$current_events = get_events();
?>
<!DOCTYPE html>
<head>
    <title>Event Manager | Gomukh Fab</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        main { padding: 40px; min-height: 500px; color: var(--text-color); background-color: var(--bg-color); }
        .manager-container { max-width: 800px; margin: 0 auto; background: var(--card-bg); padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px var(--shadow); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid var(--border-color); padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; color: #333; }
        .delete-btn { background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        form input, form textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid var(--border-color); border-radius: 4px; box-sizing: border-box;}
    </style>
</head>
<body>
    <div id="navbar">
        <nav>
            <div class="navbar1"><a href="index.php">Home</a></div>
            <div class="navbar1"><a href="admin_dashboard.php">Admin Dashboard</a></div>
            <div class="navbar1"><a href="logout.php">Logout</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    <main>
        <div class="manager-container">
            <h2>Practical 12: Event Management (CRUD)</h2>
            <p>This module simulates **Event CRUD** functionality using a text file (`events.txt`).</p>
            
            <h3>Add New Event</h3>
            <form method="POST">
                <input type="text" name="title" placeholder="Event Title" required>
                <input type="date" name="date" required>
                <textarea name="description" placeholder="Description" rows="3" required></textarea>
                <button type="submit" name="add_event" style="background-color: #28a745; color: white; padding: 10px; border: none; border-radius: 4px;">Add Event</button>
            </form>

            <h3 style="margin-top: 30px;">Current Events (Total: <?php echo count($current_events); ?>)</h3>
            <?php if (empty($current_events)): ?>
                <p>No events found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($current_events as $event): ?>
                        <tr>
                            <td><?php echo $event['id']; ?></td>
                            <td><?php echo $event['title']; ?></td>
                            <td><?php echo $event['date']; ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="delete_id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this event?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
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