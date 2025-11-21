<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get filter parameters
$month = isset($_GET['month']) ? sanitize($_GET['month']) : 'All';

// Build query with prepared statement
if ($month !== 'All') {
    $stmt = $conn->prepare("SELECT id, date, type, category, description, amount 
                           FROM transactions 
                           WHERE user_id = ? AND DATE_FORMAT(date, '%Y-%m') = ? 
                           ORDER BY date DESC, id DESC");
    $stmt->bind_param("is", $user_id, $month);
} else {
    $stmt = $conn->prepare("SELECT id, date, type, category, description, amount 
                           FROM transactions 
                           WHERE user_id = ? 
                           ORDER BY date DESC, id DESC");
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

echo json_encode([
    'success' => true,
    'transactions' => $transactions
]);

$stmt->close();
$conn->close();
?>
