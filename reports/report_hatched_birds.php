<?php
// reports/report_hatched_birds.php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Fetch manually registered hatched birds + parent info
$stmt = $pdo->prepare("
  SELECT b.*, 
         c.father_bird_id, fb.species_name AS father_species, fb.ring_number AS father_ring,
         c.mother_bird_id, mb.species_name AS mother_species, mb.ring_number AS mother_ring,
         DATEDIFF(CURDATE(), b.date_of_birth) AS days_old
  FROM birds b
  LEFT JOIN clutch c ON b.clutch_id = c.clutch_id
  LEFT JOIN birds fb ON c.father_bird_id = fb.bird_id
  LEFT JOIN birds mb ON c.mother_bird_id = mb.bird_id
  WHERE b.origin = 'Hatched'
  ORDER BY b.date_of_birth DESC
");
$stmt->execute();
$birds = $stmt->fetchAll();
?>

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary font-weight-bold">Hatched Bird Report</h4>
    <div>
      <button class="btn btn-outline-secondary btn-sm" onclick="printReport()">🖨️ Print</button>
      <a href="export_hatched_birds_csv.php" class="btn btn-outline-success btn-sm">📤 Export CSV</a>
    </div>
  </div>

  <?php if (count($birds) > 0): ?>
    <div id="reportContent" class="table-responsive">
      <table class="table table-bordered table-hover small">
        <thead class="thead-light">
          <tr>
            <th>Bird ID</th>
            <th>Clutch</th>
            <th>Egg</th>
            <th>Species</th>
            <th>Type</th>
            <th>Gender</th>
            <th>DOB</th>
            <th>Age</th>
            <th>Father</th>
            <th>Mother</th>
            <th>Ring No.</th>
            <th>DNA Card</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($birds as $bird): ?>
            <?php
              $ageText = 'N/A';
              if (!empty($bird['date_of_birth']) && $bird['date_of_birth'] !== '0000-00-00') {
                $ageDays = is_numeric($bird['days_old']) ? (int)$bird['days_old'] : 0;
                $years = floor($ageDays / 365);
                $months = floor(($ageDays % 365) / 30);
                $days = $ageDays % 30;
                $ageText = ($years ? $years . 'Y ' : '') . ($months ? $months . 'M ' : '') . ($days ? $days . 'D' : '');
              }

              $fatherInfo = $bird['father_bird_id']
                ? $bird['father_bird_id'] . " ({$bird['father_species']}, {$bird['father_ring']})"
                : '-';
              $motherInfo = $bird['mother_bird_id']
                ? $bird['mother_bird_id'] . " ({$bird['mother_species']}, {$bird['mother_ring']})"
                : '-';
            ?>
            <tr>
              <td><?= htmlspecialchars($bird['bird_id']) ?></td>
              <td><?= htmlspecialchars($bird['clutch_id']) ?></td>
              <td><?= htmlspecialchars($bird['egg_id']) ?></td>
              <td><?= htmlspecialchars($bird['species_name']) ?></td>
              <td><?= htmlspecialchars($bird['bird_type']) ?></td>
              <td><?= htmlspecialchars($bird['gender']) ?></td>
              <td>
                <?= !empty($bird['date_of_birth']) && $bird['date_of_birth'] !== '0000-00-00'
                  ? date('d-m-Y', strtotime($bird['date_of_birth']))
                  : 'N/A' ?>
              </td>
              <td><?= $ageText ?></td>
              <td><?= $fatherInfo ?></td>
              <td><?= $motherInfo ?></td>
              <td><?= htmlspecialchars($bird['ring_number']) ?></td>
              <td><?= htmlspecialchars($bird['dna_card_number']) ?></td>
              <td><?= htmlspecialchars($bird['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">No hatched birds found.</div>
  <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
function printReport() {
  const content = document.getElementById("reportContent").innerHTML;
  const win = window.open('', '', 'width=900,height=650');
  win.document.write(`
    <html><head>
    <title>Print Hatched Bird Report</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>body{ font-size:12px; padding:20px; }</style>
    </head><body>
    <h4 class="text-center mb-4">ASLB Hatched Bird Report</h4>
    ${content}
    </body></html>
  `);
  win.document.close();
  win.print();
}
</script>
