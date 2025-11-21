<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$date = isset($_POST['date']) ? sanitize($_POST['date']) : null;
$type = isset($_POST['type']) ? sanitize($_POST['type']) : null;
$category = isset($_POST['category']) ? sanitize($_POST['category']) : null;
$description = isset($_POST['description']) ? sanitize($_POST['description']) : '';
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

if ($id <= 0 || !$date || !$type || !$category || $amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data provided']);
    exit();
}

// Update only if transaction belongs to current user
$stmt = $conn->prepare("UPDATE transactions 
                       SET date = ?, type = ?, category = ?, description = ?, amount = ? 
                       WHERE id = ? AND user_id = ?");
$stmt->bind_param("ssssdii", $date, $type, $category, $description, $amount, $id, $user_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Transaction updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Transaction not found or no changes made']);
}

$stmt->close();
$conn->close();
?>
