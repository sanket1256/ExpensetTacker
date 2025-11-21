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
$transaction_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($transaction_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid transaction ID']);
    exit();
}

// Delete only if transaction belongs to current user
$stmt = $conn->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $transaction_id, $user_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Transaction deleted']);
} else {
    echo json_encode(['success' => false, 'message' => 'Transaction not found or already deleted']);
}

$stmt->close();
$conn->close();
?>
