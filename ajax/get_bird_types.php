<?php
require_once '../includes/db.php';

if (isset($_POST['species_name'])) {
    $species = $_POST['species_name'];

    $stmt = $pdo->prepare("SELECT DISTINCT species_type FROM bird_reference WHERE species_name = ? ORDER BY species_type");
    $stmt->execute([$species]);
    $types = $stmt->fetchAll();

    echo '<option value="">-- Select Bird Type --</option>';
    foreach ($types as $row) {
        echo '<option value="' . htmlspecialchars($row['species_type']) . '">' . htmlspecialchars($row['species_type']) . '</option>';
    }
}
