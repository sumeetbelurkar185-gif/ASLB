<?php
// reports/export_hatched_birds_csv.php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';

// Set headers to force download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=hatched_birds_report.csv');

$output = fopen('php://output', 'w');

// Column headers
fputcsv($output, [
    'Bird ID', 'Clutch ID', 'Egg ID', 'Species Name', 'Bird Type',
    'Gender', 'Date of Birth', 'Age', 'Ring Number',
    'DNA Card Number', 'Status'
]);

// Fetch data
$stmt = $pdo->prepare("
  SELECT *, DATEDIFF(CURDATE(), date_of_birth) AS days_old
  FROM birds
  WHERE origin = 'Hatched'
  ORDER BY date_of_birth DESC
");
$stmt->execute();
$birds = $stmt->fetchAll();

// Process rows
foreach ($birds as $b) {
    $days = (int)$b['days_old'];
    $y = floor($days / 365);
    $m = floor(($days % 365) / 30);
    $d = $days % 30;
    $age = ($y ? "{$y}Y " : '') . ($m ? "{$m}M " : '') . ($d ? "{$d}D" : '');

    fputcsv($output, [
        $b['bird_id'],
        $b['clutch_id'],
        $b['egg_id'],
        $b['species_name'],
        $b['bird_type'],
        $b['gender'],
        date('d-m-Y', strtotime($b['date_of_birth'])),
        $age,
        $b['ring_number'],
        $b['dna_card_number'],
        $b['status']
    ]);
}

fclose($output);
exit;
