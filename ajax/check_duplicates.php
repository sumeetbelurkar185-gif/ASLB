<?php
// ajax/check_duplicates.php
require_once '../includes/db.php';

$ring = $_POST['ring'] ?? '';
$dna = $_POST['dna'] ?? '';

$response = ['ring_exists' => false, 'dna_exists' => false];

if ($ring) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM birds WHERE ring_number = ?");
    $stmt->execute([$ring]);
    $response['ring_exists'] = $stmt->fetchColumn() > 0;
}

if ($dna) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM birds WHERE dna_card_number = ?");
    $stmt->execute([$dna]);
    $response['dna_exists'] = $stmt->fetchColumn() > 0;
}

echo json_encode($response);
exit;
