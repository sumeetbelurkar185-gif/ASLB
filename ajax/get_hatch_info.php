<?php
// ajax/get_hatch_info.php
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_POST['egg_id']) || empty($_POST['egg_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Egg ID missing']);
    exit;
}

$egg_id = $_POST['egg_id'];

// Fetch hatch_date for selected egg
$stmt = $pdo->prepare("SELECT hatch_date FROM egg WHERE egg_id = ? AND status = 'Hatched'");
$stmt->execute([$egg_id]);
$hatch_date = $stmt->fetchColumn();

if (!$hatch_date || $hatch_date === '0000-00-00') {
    echo json_encode(['status' => 'error', 'message' => 'No valid hatch date found']);
    exit;
}

// Calculate age
$now = new DateTime();
$hatchDateObj = new DateTime($hatch_date);
$interval = $hatchDateObj->diff($now);

$age = '';
if ($interval->y > 0) $age .= $interval->y . 'Y ';
if ($interval->m > 0) $age .= $interval->m . 'M ';
if ($interval->d > 0) $age .= $interval->d . 'D';

$age = trim($age) ?: '0D';

echo json_encode([
    'status' => 'success',
    'hatch_date' => $hatch_date,
    'age' => $age
]);
