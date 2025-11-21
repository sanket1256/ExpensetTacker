<?php
require_once 'config.php';
requireLogin();

// Accept POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../public/add-expense.html");
    exit();
}

$conn = getDBConnection();

// Validation & sanitization
$user_id = $_SESSION['user_id'];
$date = isset($_POST['date']) ? sanitize($_POST['date']) : null;
$category = isset($_POST['category']) ? sanitize($_POST['category']) : null;
$desc = isset($_POST['description']) ? sanitize($_POST['description']) : (isset($_POST['desc']) ? sanitize($_POST['desc']) : '');
$amount = isset($_POST['amount']) ? trim($_POST['amount']) : null;
$type = isset($_POST['type']) ? sanitize($_POST['type']) : 'Expense';

if (!$date || !$amount || !$category) {
    echo "<script>alert('Please provide date, category and amount'); window.location='../public/add-expense.html';</script>";
    exit();
}

// Ensure decimal amount
$amount = floatval(str_replace(',', '', $amount));

// Insert into transactions table using prepared statement
$stmt = $conn->prepare("INSERT INTO transactions (user_id, date, type, category, description, amount) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssd", $user_id, $date, $type, $category, $desc, $amount);

if ($stmt->execute()) {
    // Redirect directly to dashboard without alert
    header("Location: dashboard.php");
    exit();
} else {
    echo "<script>alert('Error saving transaction'); window.location='../public/add-expense.html';</script>";
}

$stmt->close();
$conn->close();
?>
