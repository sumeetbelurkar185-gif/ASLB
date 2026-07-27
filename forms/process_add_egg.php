<?php
// forms/process_add_egg.php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $egg_id     = $_POST['egg_id'] ?? '';
    $clutch_id  = $_POST['clutch_id'] ?? '';
    $egg_number = $_POST['egg_number'] ?? '';
    $laid_date  = $_POST['laid_date'] ?? '';
    $status     = $_POST['status'] ?? 'Laid';

    if (!$egg_id || !$clutch_id || !$egg_number || !$laid_date) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: form_add_egg.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO egg (egg_id, clutch_id, egg_number, laid_date, status, created_at)
                               VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$egg_id, $clutch_id, $egg_number, $laid_date, $status]);

        $_SESSION['success'] = "Egg '{$egg_id}' recorded successfully.";
        header("Location: ../index.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: form_add_egg.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: ../index2.php");
    exit;
}
