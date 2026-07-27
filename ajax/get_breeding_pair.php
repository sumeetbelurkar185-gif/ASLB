<?php
// ajax/get_breeding_pair.php
require_once '../includes/db.php';

if (isset($_POST['species_name'])) {
    $species = $_POST['species_name'];

    // Age filter: at least 8 months old
    $minDate = date('Y-m-d', strtotime('-8 months'));

    // Fetch eligible male birds
    $maleStmt = $pdo->prepare("SELECT bird_id FROM birds WHERE species_name = ? AND gender = 'Male' AND date_of_birth <= ? AND status = 'Alive'");
    $maleStmt->execute([$species, $minDate]);
    $males = $maleStmt->fetchAll();

    // Fetch eligible female birds
    $femaleStmt = $pdo->prepare("SELECT bird_id FROM birds WHERE species_name = ? AND gender = 'Female' AND date_of_birth <= ? AND status = 'Alive'");
    $femaleStmt->execute([$species, $minDate]);
    $females = $femaleStmt->fetchAll();

    // Build options
    $maleOptions = '<option value="">-- Select Father Bird --</option>';
    foreach ($males as $m) {
        $maleOptions .= '<option value="' . htmlspecialchars($m['bird_id']) . '">' . htmlspecialchars($m['bird_id']) . '</option>';
    }

    $femaleOptions = '<option value="">-- Select Mother Bird --</option>';
    foreach ($females as $f) {
        $femaleOptions .= '<option value="' . htmlspecialchars($f['bird_id']) . '">' . htmlspecialchars($f['bird_id']) . '</option>';
    }

    echo json_encode([
        'males' => $maleOptions,
        'females' => $femaleOptions
    ]);
}
