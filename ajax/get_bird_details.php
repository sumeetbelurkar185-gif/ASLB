<?php
// ajax/get_bird_details.php
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_POST['bird_id']) || empty($_POST['bird_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Bird ID missing.']);
    exit;
}

$bird_id = $_POST['bird_id'];

$stmt = $pdo->prepare("SELECT species_name, bird_type, gender, ring_number, ring_colour, bloodline, date_of_birth FROM birds WHERE bird_id = ?");
$stmt->execute([$bird_id]);
$bird = $stmt->fetch(PDO::FETCH_ASSOC);

if ($bird) {
    echo json_encode(['status' => 'success', 'data' => $bird]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Bird not found.']);
}
