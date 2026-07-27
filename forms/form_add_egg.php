<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Generate next Egg ID
$stmt = $pdo->query("SELECT egg_id FROM egg ORDER BY egg_id DESC LIMIT 1");
$lastId = $stmt->fetchColumn();
$nextId = 'E001';
if ($lastId) {
    $num = (int)substr($lastId, 1) + 1;
    $nextId = 'E' . str_pad($num, 3, '0', STR_PAD_LEFT);
}

// Fetch active clutches
$clutches = $pdo->query("SELECT clutch_id FROM clutch WHERE status = 'Active' ORDER BY clutch_id ASC")->fetchAll();
?>
<link rel="stylesheet" href="../assets/css/global.css">
<div class="container mt-5">
    <div class="card animate-fade">
    <h4 class="mb-4 text-primary font-weight-bold">Record New Egg</h4>

    <form method="POST" action="process_add_egg.php">
        <div class="form-group">
            <label>Egg ID:</label>
            <input type="text" name="egg_id" class="form-control" value="<?= $nextId ?>" readonly>
        </div>

        <div class="form-group">
            <label>Clutch ID:</label>
            <select name="clutch_id" id="clutch_id" class="form-control" required>
                <option value="">-- Select Clutch --</option>
                <?php foreach ($clutches as $cl): ?>
                    <option value="<?= $cl['clutch_id'] ?>"><?= $cl['clutch_id'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Egg Number (within clutch):</label>
            <input type="number" name="egg_number" id="egg_number" class="form-control" readonly required>
        </div>

        <div class="form-group">
            <label>Laying Date:</label>
            <input type="date" name="laid_date" class="form-control" max="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label>Status:</label>
            <select name="status" class="form-control">
                <option value="Laid" selected>Laid</option>
                <option value="Broken">Broken</option>
                <option value="Unfertile">Unfertile</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Egg Record</button>
        <a href="../index2.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>

<script src="../assets/js/jquery.min.js"></script>
<script>
$(document).ready(function () {
    $('#clutch_id').change(function () {
        let clutchId = $(this).val();
        if (clutchId) {
            $.post('../ajax/get_next_egg_number.php', { clutch_id: clutchId }, function (response) {
                console.log("Response from get_next_egg_number:", response);
                if (response.status === 'success') {
                    $('#egg_number').val(response.next_egg_number);
                } else {
                    $('#egg_number').val('');
                    alert(response.message);
                }
            }, 'json');
        } else {
            $('#egg_number').val('');
        }
    });
});
</script>
