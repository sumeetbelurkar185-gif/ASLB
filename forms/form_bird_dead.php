<?php
require_once '../includes/db.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

/* ===============================
   FETCH ALIVE BIRDS
================================ */
$stmt = $pdo->query("
    SELECT bird_id, species_name
    FROM birds
    WHERE status = 'Alive'
    ORDER BY bird_id ASC
");
$birds = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="../assets/css/global.css">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Register Deceased Bird</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="save_bird_deceased.php">

                <!-- SELECT BIRD -->
                <div class="form-group mb-3">
                    <label>Select Bird *</label>
                    <select name="bird_id" class="form-control" required>
                        <option value="">-- Select Bird --</option>
                        <?php foreach ($birds as $bird): ?>
                            <option value="<?= $bird['bird_id']; ?>">
                                <?= $bird['bird_id']; ?> - <?= htmlspecialchars($bird['species_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- DATE -->
                <div class="form-group mb-3">
                    <label>Date of Death *</label>
                    <input type="date" name="death_date" class="form-control" required>
                </div>

                <!-- CAUSE -->
                <div class="form-group mb-3">
                    <label>Cause of Death *</label>
                    <select name="cause" class="form-control" required>
                        <option value="">-- Select Cause --</option>
                        <option value="Illness">Illness</option>
                        <option value="Accident">Accident</option>
                        <option value="Predator Attack">Predator Attack</option>
                        <option value="Natural">Natural</option>
                        <option value="Unknown">Unknown</option>
                    </select>
                </div>

                <!-- NOTES -->
                <div class="form-group mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-danger w-100">
                    Register Deceased Bird
                </button>

            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>