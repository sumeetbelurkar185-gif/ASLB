<?php
// ajax/update_egg_status.php
require_once '../includes/db.php';
header('Content-Type: application/json');

// Validate input
if (!isset($_POST['egg_id'], $_POST['status'], $_POST['status_date'])) {
  echo json_encode(['status' => 'error', 'message' => 'Missing parameters.']);
  exit;
}

$egg_id = $_POST['egg_id'];
$status = $_POST['status'];
$status_date = $_POST['status_date'];

$validStatuses = ['Laid', 'Hatched', 'Broken', 'Unfertile', 'Dead in Shell'];
if (!in_array($status, $validStatuses)) {
  echo json_encode(['status' => 'error', 'message' => 'Invalid status.']);
  exit;
}

try {
  // Build SQL query dynamically
  $query = "UPDATE egg SET status = ?";
  $params = [$status];

  if ($status === 'Hatched') {
    $query .= ", hatch_date = ?";
    $params[] = $status_date;
  }

  $query .= " WHERE egg_id = ?";
  $params[] = $egg_id;

  // Execute update
  $stmt = $pdo->prepare($query);
  $stmt->execute($params);

  echo json_encode(['status' => 'success', 'message' => 'Egg status updated.']);

} catch (PDOException $e) {
  echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
