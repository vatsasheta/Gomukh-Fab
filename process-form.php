<?php
require_once 'security.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_form'])) {
    
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Please enter a valid name";
    }
    
    if (empty($email) || !validateEmail($email)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (empty($message) || strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters";
    }
    
    if (empty($errors)) {
        $timestamp = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        
        $sanitized_message = str_replace(["\n", "\r", ","], ["\\n", "", "\\,"], $message);
        
        $data_line = implode(",", [
            $timestamp,
            $name,
            $email,
            $sanitized_message,
            $ip_address,
            'new'
        ]) . "\n";
        
        $file = "contact_messages.txt";
        
        if (file_put_contents($file, $data_line, FILE_APPEND | LOCK_EX) !== false) {
            logSecurityEvent('CONTACT_FORM', "Contact form submitted by: $name ($email)", 'INFO');
            header("Location: contact.php?success=1");
            exit();
        } else {
            die("Error: Could not save the message. <a href='contact.php'>Go Back</a>");
        }
    } else {
        echo "<h2>Errors</h2><ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul><a href='contact.php'>Go Back</a>";
        exit();
    }
} else {
    header("Location: contact.php");
    exit();
}
?>