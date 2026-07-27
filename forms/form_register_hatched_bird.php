<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

/* Generate next HB ID */
$stmt = $pdo->query("SELECT bird_id FROM birds WHERE bird_id LIKE 'HB%' ORDER BY bird_id DESC LIMIT 1");
$lastId = $stmt->fetchColumn();
$nextId = 'HB001';
if ($lastId) {
    $num = (int)substr($lastId, 2) + 1;
    $nextId = 'HB' . str_pad($num, 3, '0', STR_PAD_LEFT);
}


/* Fetch clutches */
$clutches = $pdo->query("SELECT clutch_id FROM clutch ORDER BY clutch_id ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Hatched Bird</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/global.css">
<link rel="stylesheet" href="../assets/css/global.css">
</head>

<body>
<div class="container">
    <div class="card animate-fade">

        <h2 class="page-title">🐣 Register Hatched Bird</h2>

        <form method="POST"
              action="process_register_hatched_bird.php"
              enctype="multipart/form-data">

            <div class="form-group">
                <label>Hatched Bird ID</label>
                <input type="text"
                       name="bird_id"
                       class="form-control"
                       value="<?= $nextId ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Clutch ID</label>
                <select name="clutch_id" class="form-control" required>
                    <option value="">-- Select --</option>
                    <?php foreach ($clutches as $c): ?>
                        <option value="<?= $c['clutch_id'] ?>">
                            <?= $c['clutch_id'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Egg ID</label>
                <input type="text" name="egg_id" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Species Name</label>
                <input type="text" name="species_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Bird Type</label>
                <input type="text" name="bird_type" class="form-control">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">-- Select --</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control">
            </div>

            <div class="form-group">
                <label>Age</label>
                <input type="text" name="age" class="form-control">
            </div>

            <div class="form-group">
                <label>Ring Number</label>
                <input type="text" name="ring_number" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Ring Colour</label>
                <input type="text" name="ring_colour" class="form-control">
            </div>

            <!-- <div class="form-group">
                <label>DNA Card Number</label>
                <input type="text" name="dna_card_number" class="form-control">
            </div> -->

            <!-- IMAGE UPLOAD -->
            <div class="form-group">
                <label>Bird Image</label>
                <input type="file"
                       name="bird_image"
                       class="form-control"
                       accept="image/*">
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes"
                          class="form-control"
                          rows="3"></textarea>
            </div>

            <!-- Hidden Fields -->
            <input type="hidden" name="origin" value="Hatched">
            <input type="hidden" name="status" value="Alive">

            <!-- Buttons -->
            <div class="form-group">
                <button type="submit" class="btn btn-success">
                    Save Bird
                </button>
                <a href="../index2.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

</div>
</div>
</body>
</html>
