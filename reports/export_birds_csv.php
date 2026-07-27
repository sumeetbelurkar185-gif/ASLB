<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=bird_report.csv');

$output = fopen('php://output', 'w');

// CSV headers
fputcsv($output, [
    'Bird ID', 'Species', 'Type', 'Gender', 'DOB', 'Ring No.',
    'Ring Colour', 'DNA Card', 'Cost (₹)', 'Source', 'Origin', 'Status', 'Registered'
]);

$stmt = $pdo->query("SELECT * FROM birds ORDER BY bird_id ASC");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['bird_id'],
        $row['species_name'],
        $row['bird_type'],
        $row['gender'],
        date('d-m-Y', strtotime($row['date_of_birth'])),
        $row['ring_number'],
        $row['ring_colour'],
        $row['dna_card_number'],
        $row['cost'] ?? '',
        $row['source'] ?? '',
        $row['origin'],
        $row['status'],
        date('d-m-Y', strtotime($row['registered_at']))
    ]);
}

fclose($output);
exit;
