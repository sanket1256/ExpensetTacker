<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDBConnection();
    
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    // Check if user already exists using prepared statement
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists. Please login.'); 
        window.location.href='../public/login.html';</script>";
    } else {
        // Hash password before storing
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user using prepared statement
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed);
        
        if ($stmt->execute()) {
            echo "<script>alert('Signup successful! Please login now.'); 
            window.location.href='../public/login.html';</script>";
        } else {
            echo "<script>alert('Error: Unable to sign up. Try again later.'); 
            window.location.href='../public/login.html';</script>";
        }
    }
    
    $stmt->close();
    $conn->close();
}
?>
