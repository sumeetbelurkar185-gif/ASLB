<?php
// forms/form_bird_sale.php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Fetch unsold birds (status = Alive)
$stmt = $pdo->query("SELECT bird_id, species_name FROM birds WHERE status = 'Alive' ORDER BY bird_id ASC");
$aliveBirds = $stmt->fetchAll();
?>
<link rel="stylesheet" href="../assets/css/global.css">
<div class="container mt-5">
   <div class="card animate-fade">
  <h4 class="mb-4 text-primary font-weight-bold">Record Bird Sale</h4>

  <form method="POST" action="process_bird_sale.php">
    <div class="form-group">
      <label for="bird_id">Bird ID:</label>
      <select name="bird_id" id="bird_id" class="form-control" required>
        <option value="">-- Select Bird --</option>
        <?php foreach ($aliveBirds as $bird): ?>
          <option value="<?= $bird['bird_id'] ?>">
            <?= $bird['bird_id'] ?> - <?= htmlspecialchars($bird['species_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div id="birdDetails" class="mt-3 border rounded p-3 bg-light" style="display:none;">
      <strong>Bird Details:</strong>
      <p id="detailsContent" class="mb-0 small text-muted"></p>
    </div>

    <div class="form-group mt-3">
      <label for="sale_date">Sale Date:</label>
      <input type="date" name="sale_date" class="form-control" max="<?= date('Y-m-d') ?>" required>
    </div>

    <div class="form-group">
      <label for="sale_price">Sale Price (₹):</label>
      <input type="number" step="0.01" name="sale_price" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="buyer_name">Buyer Name:</label>
      <input type="text" name="buyer_name" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="notes">Notes (optional):</label>
      <textarea name="notes" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Save Sale</button>
    <a href="../index2.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

<!-- AJAX to fetch bird details -->
<script src="../assets/js/jquery.min.js"></script>
<script>
$(document).ready(function () {
  $('#bird_id').change(function () {
    const birdId = $(this).val();
    if (!birdId) {
      $('#birdDetails').hide();
      return;
    }

    $.post('../ajax/get_bird_details.php', { bird_id: birdId }, function (res) {
      if (res.status === 'success') {
        const b = res.data;
        const info = `
          Species: <strong>${b.species_name ?? '-'}</strong><br>
          Type: ${b.bird_type ?? '-'}<br>
          Gender: ${b.gender ?? '-'}<br>
          Ring No: ${b.ring_number ?? '-'}
        `;
        $('#detailsContent').html(info);
        $('#birdDetails').show();
      } else {
        $('#detailsContent').html('<span class="text-danger">Bird not found.</span>');
        $('#birdDetails').show();
      }
    }, 'json');
  });
});
</script>
