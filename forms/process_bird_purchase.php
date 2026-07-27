<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bird_id = $_POST['bird_id'];
    $species_name = $_POST['species_name'];
    $bird_type = $_POST['bird_type'];
    $gender = $_POST['gender'];
    $purchase_date = $_POST['purchase_date'];
    $age_months = (int)$_POST['age_at_purchase'];
    $ring_number = trim($_POST['ring_number']);
    $ring_colour = $_POST['ring_colour'];
    $dna_card_number = trim($_POST['dna_card_number']);
    $cost = $_POST['cost'];
    $source = $_POST['source'];
    $notes = $_POST['notes'];

    // Validate required fields
    if (!$bird_id || !$species_name || !$gender || !$purchase_date || !$age_months || !$ring_number || !$cost || !$source) {
        $_SESSION['error'] = "Please fill all required fields.";
        header("Location: form_bird_purchase.php");
        exit;
    }

    // Check for duplicate ring number or DNA card
    $dupStmt = $pdo->prepare("SELECT COUNT(*) FROM birds WHERE ring_number = ? OR dna_card_number = ?");
    $dupStmt->execute([$ring_number, $dna_card_number]);
    if ($dupStmt->fetchColumn() > 0) {
        $_SESSION['error'] = "Duplicate entry: Ring Number or DNA Card Number already exists.";
        header("Location: form_bird_purchase.php");
        exit;
    }

    // Calculate date of birth by subtracting age in months
    $dob = date('Y-m-d', strtotime("-{$age_months} months", strtotime($purchase_date)));

    try {
        $stmt = $pdo->prepare("INSERT INTO birds 
            (bird_id, species_name, bird_type, gender, date_of_birth, ring_number, ring_colour, dna_card_number, cost, source, notes, origin, status, registered_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Purchased', 'Alive', NOW())");

        $stmt->execute([
            $bird_id, $species_name, $bird_type, $gender, $dob,
            $ring_number, $ring_colour, $dna_card_number, $cost, $source, $notes
        ]);

        $_SESSION['success'] = "Purchased bird '{$bird_id}' registered successfully.";
        header("Location: ../index2.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: form_bird_purchase.php");
        exit;
    }

} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: form_bird_purchase.php");
    exit;
}
