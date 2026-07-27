<?php
// ajax/get_clutch_eggs.php
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_POST['clutch_id']) || empty($_POST['clutch_id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Clutch ID is required.']);
  exit;
}

$clutch_id = $_POST['clutch_id'];

try {
  // Get clutch and parent info
  $stmt = $pdo->prepare("SELECT * FROM clutch WHERE clutch_id = ?");
  $stmt->execute([$clutch_id]);
  $clutch = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$clutch) {
    echo json_encode(['status' => 'error', 'message' => 'Clutch not found.']);
    exit;
  }

  // Get parent bird details
  $father = $pdo->prepare("SELECT bird_id, species_name, ring_number FROM birds WHERE bird_id = ?");
  $father->execute([$clutch['father_bird_id']]);
  $father_info = $father->fetch(PDO::FETCH_ASSOC);

  $mother = $pdo->prepare("SELECT bird_id, species_name, ring_number FROM birds WHERE bird_id = ?");
  $mother->execute([$clutch['mother_bird_id']]);
  $mother_info = $mother->fetch(PDO::FETCH_ASSOC);

  // Get all eggs from clutch
  $eggs = $pdo->prepare("SELECT egg_id, egg_number, laid_date, status FROM egg WHERE clutch_id = ? ORDER BY egg_number ASC");
  $eggs->execute([$clutch_id]);
  $egg_list = $eggs->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode([
    'status' => 'success',
    'parents' => [
      'father' => $father_info,
      'mother' => $mother_info
    ],
    'eggs' => $egg_list
  ]);

} catch (PDOException $e) {
  echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
