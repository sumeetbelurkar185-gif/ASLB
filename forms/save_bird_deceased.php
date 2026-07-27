<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bird_id = $_POST['bird_id'];
    $death_date = $_POST['death_date'];
    $cause = $_POST['cause'];
    $notes = $_POST['notes'] ?? null;

    if (!$bird_id || !$death_date || !$cause) {
        $_SESSION['error'] = "All required fields must be filled.";
        header("Location: form_bird_deceased.php");
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Insert into deceased table
        $stmt = $pdo->prepare("
            INSERT INTO bird_deceased (bird_id, death_date, cause, notes)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$bird_id, $death_date, $cause, $notes]);

        // Update bird status
        $stmt = $pdo->prepare("
            UPDATE birds SET status = 'Deceased' WHERE bird_id = ?
        ");
        $stmt->execute([$bird_id]);

        $pdo->commit();

        $_SESSION['success'] = "Bird marked as deceased successfully.";
        header("Location: ../index2.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: form_bird_deceased.php");
        exit;
    }
}
