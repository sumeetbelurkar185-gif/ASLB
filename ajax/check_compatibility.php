<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$father_id = $_POST['father_bird_id'] ?? '';
$mother_id = $_POST['mother_bird_id'] ?? '';

/* CHECK EMPTY */
if (!$father_id || !$mother_id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Both bird IDs are required.'
    ]);
    exit;
}

/* SAME BIRD CHECK */
if ($father_id === $mother_id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Father and Mother cannot be the same bird.'
    ]);
    exit;
}

/* FETCH BIRD DATA */
$stmt = $pdo->prepare("
    SELECT bird_id, bloodline, clutch_id, source 
    FROM birds 
    WHERE bird_id IN (?, ?)
");
$stmt->execute([$father_id, $mother_id]);
$birds = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($birds) !== 2) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Bird data not found.'
    ]);
    exit;
}

/* ORGANIZE DATA */
$data = [];
foreach ($birds as $b) {
    $data[$b['bird_id']] = $b;
}

$father = $data[$father_id];
$mother = $data[$mother_id];

/* RULE 1: PURCHASED BIRD = VALID */
if ($father['source'] === 'purchased' || $mother['source'] === 'purchased') {

    echo json_encode([
        'status' => 'valid',
        'message' => 'Compatible Pair: Purchased bird involved.',
        'action' => 'create_clutch'
    ]);
    exit;
}

/* RULE 2: SAME BLOODLINE */
if (!empty($father['bloodline']) && $father['bloodline'] === $mother['bloodline']) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid Pair: Same bloodline.'
    ]);
    exit;
}

/* RULE 3: SAME PARENTS */
if ($father['clutch_id'] && $mother['clutch_id']) {

    $stmt = $pdo->prepare("
        SELECT clutch_id, father_bird_id, mother_bird_id 
        FROM clutch 
        WHERE clutch_id IN (?, ?)
    ");
    $stmt->execute([$father['clutch_id'], $mother['clutch_id']]);
    $clutches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($clutches) === 2) {

        if (
            $clutches[0]['father_bird_id'] === $clutches[1]['father_bird_id'] &&
            $clutches[0]['mother_bird_id'] === $clutches[1]['mother_bird_id']
        ) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid Pair: Same parental bloodline.'
            ]);
            exit;
        }
    }
}

/* FINAL RESULT */
echo json_encode([
    'status' => 'valid',
    'message' => 'Pair is compatible!',
    'action' => 'create_clutch'
]);