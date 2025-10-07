<?php
session_start();
require_once 'db_config.php';

function checkSession() {
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: login.php");
        exit;
    }
    
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        session_destroy();
        header("Location: login.php?expired=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

checkSession();

if ($_SESSION['username'] !== 'Vatsa') {
    die("Access Denied. You must be logged in as 'admin' to manage students.");
}

$students_file = "students.txt";
$use_database = ($link !== false && $link !== null);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_student'])) {
        $student_data = [
            'student_id' => sanitizeInput($_POST['student_id']),
            'name' => sanitizeInput($_POST['name']),
            'email' => sanitizeInput($_POST['email']),
            'course' => sanitizeInput($_POST['course']),
            'year' => sanitizeInput($_POST['year']),
            'phone' => sanitizeInput($_POST['phone'])
        ];
        
        if (addStudent($student_data)) {
            $success_msg = "Student added successfully!";
        } else {
            $error_msg = "Error adding student. Check if student ID already exists.";
        }
        
    } elseif (isset($_POST['delete_student'])) {
        $student_id = sanitizeInput($_POST['student_id']);
        
        if (deleteStudent($student_id)) {
            $success_msg = "Student deleted successfully!";
        } else {
            $error_msg = "Error deleting student.";
        }
    }
}

$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

function getStudents($search = '') {
    global $link, $students_file, $use_database;
    
    if ($use_database) {
        $sql = "SELECT * FROM students";
        if (!empty($search)) {
            $search_term = "%$search%";
            $sql .= " WHERE name LIKE ? OR email LIKE ? OR student_id LIKE ? OR course LIKE ?";
        }
        $sql .= " ORDER BY name";
        
        if (!empty($search)) {
            $stmt = mysqli_prepare($link, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $search_term, $search_term, $search_term, $search_term);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        } else {
            $result = mysqli_query($link, $sql);
        }
        
        $students = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $students[] = $row;
            }
        }
        
        return $students;
    } else {
        if (!file_exists($students_file)) return [];
        
        $lines = file($students_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $students = [];
        
        foreach ($lines as $line) {
            $data = explode(",", trim($line));
            if (count($data) >= 6) {
                $student = [
                    'student_id' => $data[0],
                    'name' => $data[1],
                    'email' => $data[2],
                    'course' => $data[3],
                    'year' => $data[4],
                    'phone' => $data[5]
                ];
                
                if (empty($search) || 
                    stripos($student['name'], $search) !== false ||
                    stripos($student['email'], $search) !== false ||
                    stripos($student['student_id'], $search) !== false ||
                    stripos($student['course'], $search) !== false) {
                    $students[] = $student;
                }
            }
        }
        
        return $students;
    }
}

function addStudent($data) {
    global $link, $students_file, $use_database;
    
    $existing = getStudentById($data['student_id']);
    if ($existing) {
        return false;
    }
    
    if ($use_database) {
        $stmt = mysqli_prepare($link, "INSERT INTO students (student_id, name, email, course, year, phone) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssss", 
                $data['student_id'], $data['name'], $data['email'], 
                $data['course'], $data['year'], $data['phone']
            );
            
            $success = mysqli_stmt_execute($stmt);
            if ($success) {
                logDatabaseOperation("INSERT", "students", "Student ID: " . $data['student_id']);
            }
            
            return $success;
        }
    } else {
        $student_line = implode(",", array_values($data)) . "\n";
        return file_put_contents($students_file, $student_line, FILE_APPEND | LOCK_EX) !== false;
    }
    
    return false;
}

function deleteStudent($student_id) {
    global $link, $students_file, $use_database;
    
    if ($use_database) {
        $stmt = mysqli_prepare($link, "DELETE FROM students WHERE student_id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $student_id);
            $success = mysqli_stmt_execute($stmt);
            
            if ($success) {
                logDatabaseOperation("DELETE", "students", "Student ID: $student_id");
            }
            
            return $success;
        }
    } else {
        $students = getStudents();
        $new_content = "";
        $deleted = false;
        
        foreach ($students as $student) {
            if ($student['student_id'] !== $student_id) {
                $new_content .= implode(",", array_values($student)) . "\n";
            } else {
                $deleted = true;
            }
        }
        
        file_put_contents($students_file, $new_content, LOCK_EX);
        return $deleted;
    }
    
    return false;
}

function getStudentById($student_id) {
    $students = getStudents();
    foreach ($students as $student) {
        if ($student['student_id'] === $student_id) {
            return $student;
        }
    }
    return null;
}

$students = getStudents($search);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Manager | Gomukh Fab</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        main { padding: 40px; min-height: 600px; color: var(--text-color); background-color: var(--bg-color); }
        .manager-container { max-width: 1000px; margin: 0 auto; background: var(--card-bg); padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px var(--shadow); }
        .form-section { background: var(--bg-color); padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid var(--border-color); }
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-row input, .form-row select { flex: 1; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px; }
        .search-section { margin-bottom: 20px; }
        .search-section input { width: 300px; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid var(--border-color); padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; color: #333; font-weight: bold; }
        .btn { padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--bg-color); padding: 20px; border-radius: 8px; border: 1px solid var(--border-color); text-align: center; flex: 1; }
        .stat-number { font-size: 24px; font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <div id="navbar">
        <nav>
            <div class="navbar1"><a href="index.php">Home</a></div>
            <div class="navbar1"><a href="admin_dashboard.php">Admin Dashboard</a></div>
            <div class="navbar1"><a href="event_manager.php">Manage Events</a></div>
            <div class="navbar1"><a href="view_messages.php">View Messages</a></div>
            <div class="navbar1"><a href="logout.php">Logout</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    
    <main>
        <div class="manager-container">
            <h2>Practical 11: Student Data Management</h2>
            <p>Storage: <?php echo $use_database ? 'MySQL Database' : 'File-based System'; ?></p>
            
            <?php if (isset($success_msg)): ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_msg)): ?>
                <div class="alert alert-error"><?php echo $error_msg; ?></div>
            <?php endif; ?>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($students); ?></div>
                    <div>Total Students</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $use_database ? 'MySQL' : 'File'; ?></div>
                    <div>Storage Type</div>
                </div>
            </div>
            
            <div class="form-section">
                <h3>Add New Student</h3>
                <form method="POST">
                    <div class="form-row">
                        <input type="text" name="student_id" placeholder="Student ID (e.g., ST001)" required>
                        <input type="text" name="name" placeholder="Full Name" required>
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-row">
                        <select name="course" required>
                            <option value="">Select Course</option>
                            <option value="Computer Engineering">Computer Engineering</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Electronics & Communication">Electronics & Communication</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Textile Engineering">Textile Engineering</option>
                        </select>
                        <select name="year" required>
                            <option value="">Select Year</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                        <input type="tel" name="phone" placeholder="Phone Number">
                    </div>
                    <button type="submit" name="add_student" class="btn btn-success">Add Student</button>
                </form>
            </div>
            
            <div class="search-section">
                <h3>Search Students (Total: <?php echo count($students); ?>)</h3>
                <form method="GET">
                    <input type="text" name="search" placeholder="Search by name, email, student ID, or course..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if (!empty($search)): ?>
                        <a href="student_manager.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if (empty($students)): ?>
                <p>No students found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['course']); ?></td>
                            <td><?php echo htmlspecialchars($student['year']); ?></td>
                            <td><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student['student_id']); ?>">
                                    <button type="submit" name="delete_student" class="btn btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this student?');">
                                        Delete
                                    </button>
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