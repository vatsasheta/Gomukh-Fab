<?php

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'gomukh_fab_db'); 

$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($link === false) {
    error_log("Database connection failed: " . mysqli_connect_error());
    $link = null;
} else {
    mysqli_set_charset($link, "utf8");
    
    createTables($link);
}

function createTables($connection) {
   
    $users_table = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_admin BOOLEAN DEFAULT FALSE
    )";
    
    $students_table = "
    CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(20) NOT NULL UNIQUE,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        course VARCHAR(50) NOT NULL,
        year VARCHAR(10) NOT NULL,
        phone VARCHAR(15),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $events_table = "
    CREATE TABLE IF NOT EXISTS events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        event_date DATE NOT NULL,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $contact_table = "
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('new', 'read', 'replied') DEFAULT 'new'
    )";
    
    $products_table = "
    CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_code VARCHAR(50) NOT NULL UNIQUE,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        fabric_type VARCHAR(50),
        image_path VARCHAR(255),
        stock_quantity INT DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $tables = [$users_table, $students_table, $events_table, $contact_table, $products_table];
    
    foreach ($tables as $table_sql) {
        if (!mysqli_query($connection, $table_sql)) {
            error_log("Error creating table: " . mysqli_error($connection));
        }
    }
    
    createDefaultAdmin($connection);
}

function createDefaultAdmin($connection) {
    $check_admin = "SELECT id FROM users WHERE username = 'Vatsa' LIMIT 1";
    $result = mysqli_query($connection, $check_admin);
    
    if (mysqli_num_rows($result) == 0) {
        $admin_password = password_hash('Vatsa@6562', PASSWORD_DEFAULT);
        $insert_admin = "INSERT INTO users (username, email, password, is_admin) 
                        VALUES ('Vatsa', '24dce132@charusat.edu.in', '$admin_password', TRUE)";
        
        if (!mysqli_query($connection, $insert_admin)) {
            error_log("Error creating default admin: " . mysqli_error($connection));
        }
    }
}

function executeQuery($query, $params = []) {
    global $link;
    
    if (!$link) return false;
    
    if (!empty($params)) {
        $stmt = mysqli_prepare($link, $query);
        if ($stmt) {
            $types = str_repeat('s', count($params));
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            return $result ? $result : true;
        }
    } else {
        return mysqli_query($link, $query);
    }
    
    return false;
}

function sanitizeInput($input) {
    global $link;
    
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    
    if ($link) {
        $input = mysqli_real_escape_string($link, $input);
    }
    
    return $input;
}

function logDatabaseOperation($operation, $table, $details = '') {
    $log_entry = date('Y-m-d H:i:s') . " - DB $operation on $table: $details\n";
    file_put_contents("database_log.txt", $log_entry, FILE_APPEND | LOCK_EX);
}
?>