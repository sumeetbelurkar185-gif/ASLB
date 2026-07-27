<?php
// ajax/get_hatched_eggs_by_clutch.php
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_POST['clutch_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Clutch ID missing']);
    exit;
}

$clutch_id = $_POST['clutch_id'];

// Fetch species from clutch
$stmtSpecies = $pdo->prepare("
  SELECT br.species_name
  FROM clutch c
  JOIN birds b ON c.father_bird_id = b.bird_id
  JOIN bird_reference br ON b.species_name = br.species_name
  WHERE c.clutch_id = ?
  LIMIT 1
");
$stmtSpecies->execute([$clutch_id]);
$species = $stmtSpecies->fetchColumn();

// Fetch eggs that are hatched and NOT already registered in birds table
$stmt = $pdo->prepare("
  SELECT e.egg_id
  FROM egg e
  WHERE e.clutch_id = ?
    AND e.status = 'Hatched'
    AND NOT EXISTS (
      SELECT 1 FROM birds b WHERE b.egg_id = e.egg_id
    )
  ORDER BY e.egg_number ASC
");
$stmt->execute([$clutch_id]);
$eggs = $stmt->fetchAll(PDO::FETCH_COLUMN);

$options = '';
foreach ($eggs as $egg_id) {
    $options .= "<option value=\"$egg_id\">$egg_id</option>";
}

if (empty($options)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No available hatched eggs in this clutch.'
    ]);
} else {
    echo json_encode([
        'status' => 'success',
        'eggOptions' => $options,
        'species_name' => $species
    ]);
}
