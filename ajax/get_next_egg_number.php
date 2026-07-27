<?php
// ajax/get_next_egg_number.php
require_once '../includes/db.php';
header('Content-Type: application/json');

$clutch_id = $_POST['clutch_id'] ?? '';

if (!$clutch_id) {
    echo json_encode(['status' => 'error', 'message' => 'Clutch ID missing.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM egg WHERE clutch_id = ?");
    $stmt->execute([$clutch_id]);
    $count = $stmt->fetchColumn();

    $nextNumber = (int)$count + 1;

    echo json_encode(['status' => 'success', 'next_egg_number' => $nextNumber]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
