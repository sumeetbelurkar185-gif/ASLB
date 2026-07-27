<?php
// forms/process_clutch_create.php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clutch_id = $_POST['clutch_id'] ?? '';
    $species_name = $_POST['species_name'] ?? '';
    $father_id = $_POST['father_bird_id'] ?? '';
    $mother_id = $_POST['mother_bird_id'] ?? '';
    $start_date = $_POST['start_date'] ?? '';

    if (!$clutch_id || !$species_name || !$father_id || !$mother_id || !$start_date) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: form_create_clutch.php");
        exit;
    }

    if ($father_id === $mother_id) {
        $_SESSION['error'] = "Father and Mother cannot be the same bird.";
        header("Location: form_create_clutch.php");
        exit;
    }

    // Check bloodline again as safety (double validation)
    $stmt = $pdo->prepare("SELECT bird_id, bloodline, clutch_id FROM birds WHERE bird_id IN (?, ?)");
    $stmt->execute([$father_id, $mother_id]);
    $birds = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $info = [];
    foreach ($birds as $b) {
        $info[$b['bird_id']] = [
            'bloodline' => $b['bloodline'],
            'clutch_id' => $b['clutch_id']
        ];
    }

    if ($info[$father_id]['bloodline'] && $info[$father_id]['bloodline'] === $info[$mother_id]['bloodline']) {
        $_SESSION['error'] = "Invalid Pair: Same bloodline.";
        header("Location: form_create_clutch.php");
        exit;
    }

    // Check parents
    $clutches = [$info[$father_id]['clutch_id'], $info[$mother_id]['clutch_id']];
    $clutches = array_filter($clutches);

    if (count($clutches)) {
        $q = implode(',', array_fill(0, count($clutches), '?'));
        $qstmt = $pdo->prepare("SELECT father_bird_id, mother_bird_id FROM clutch WHERE clutch_id IN ($q)");
        $qstmt->execute($clutches);

        foreach ($qstmt->fetchAll() as $c) {
            if (in_array($father_id, [$c['father_bird_id'], $c['mother_bird_id']]) ||
                in_array($mother_id, [$c['father_bird_id'], $c['mother_bird_id']])) {
                $_SESSION['error'] = "Invalid Pair: Same parental bloodline.";
                header("Location: form_create_clutch.php");
                exit;
            }
        }
    }

    // All checks passed
    try {
        $stmt = $pdo->prepare("INSERT INTO clutch (clutch_id, species_name, father_bird_id, mother_bird_id, start_date, status)
                              VALUES (?, ?, ?, ?, ?, 'Active')");
        $stmt->execute([$clutch_id, $species_name, $father_id, $mother_id, $start_date]);

        $_SESSION['success'] = "Clutch '$clutch_id' created successfully.";
        header("Location: ../index.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: form_create_clutch.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Invalid access.";
    header("Location: ../index2.php");
    exit;
}
