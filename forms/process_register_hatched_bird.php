<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clutch_id = $_POST['clutch_id'];
    $egg_id = $_POST['egg_id'];
    $bird_id = $_POST['bird_id'];
    $species_name = $_POST['species_name'];
    $bird_type = $_POST['bird_type'];
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $ring_number = trim($_POST['ring_number']);
    $ring_colour = $_POST['ring_colour'];
    $dna_card_number = trim($_POST['dna_card_number']);
    $notes = $_POST['notes'];

    if (!$clutch_id || !$egg_id || !$bird_id || !$gender || !$date_of_birth || !$ring_number) {
        $_SESSION['error'] = "Please fill all required fields.";
        header("Location: form_register_hatched_bird.php?clutch_id=$clutch_id");
        exit;
    }

    // Check for duplicate ring number or DNA card
    $dupStmt = $pdo->prepare("SELECT COUNT(*) FROM birds WHERE ring_number = ? OR dna_card_number = ?");
    $dupStmt->execute([$ring_number, $dna_card_number]);
    if ($dupStmt->fetchColumn() > 0) {
        $_SESSION['error'] = "Duplicate entry: Ring Number or DNA Card Number already exists.";
        header("Location: form_register_hatched_bird.php?clutch_id=$clutch_id");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO birds 
            (bird_id, species_name, bird_type, gender, date_of_birth, ring_number, ring_colour, dna_card_number, origin, status, notes, registered_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Hatched', 'Alive', ?, NOW())");

        $stmt->execute([
            $bird_id, $species_name, $bird_type, $gender, $date_of_birth,
            $ring_number, $ring_colour, $dna_card_number, $notes
        ]);

        $_SESSION['success'] = "Hatched bird '{$bird_id}' registered successfully.";
        header("Location: ../index.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: form_register_hatched_bird.php?clutch_id=$clutch_id");
        exit;
    }

} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: ../index2.php");
    exit;
}
