<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Fetch clutch info with species and egg count
$stmt = $pdo->query("SELECT c.clutch_id, c.species_name, c.father_bird_id, c.mother_bird_id, c.start_date, c.status,
                            (SELECT COUNT(*) FROM egg e WHERE e.clutch_id = c.clutch_id) AS egg_count
                     FROM clutch c
                     ORDER BY c.clutch_id ASC");
$clutches = $stmt->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4 text-primary font-weight-bold">Clutch Report</h4>

  <div class="mb-3">
    <a href="#" onclick="window.print()" class="btn btn-outline-secondary btn-sm">🖨️ Print</a>
    <a href="#" class="btn btn-outline-success btn-sm" onclick="exportTableToCSV('clutch_report.csv')">📤 Export CSV</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-sm table-hover" id="clutchTable">
      <thead class="thead-light">
        <tr>
          <th>#</th>
          <th>Clutch ID</th>
          <th>Species</th>
          <th>Father Bird</th>
          <th>Mother Bird</th>
          <th>Start Date</th>
          <th>Status</th>
          <th>Total Eggs</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; foreach ($clutches as $c): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($c['clutch_id']) ?></td>
          <td><?= htmlspecialchars($c['species_name']) ?></td>
          <td><?= htmlspecialchars($c['father_bird_id']) ?></td>
          <td><?= htmlspecialchars($c['mother_bird_id']) ?></td>
          <td><?= date('d-m-Y', strtotime($c['start_date'])) ?></td>
          <td><?= htmlspecialchars($c['status']) ?></td>
          <td><?= (int)$c['egg_count'] ?></td>
          <td>
            <a href="report_eggs.php?clutch_id=<?= urlencode($c['clutch_id']) ?>" class="btn btn-sm btn-info">Show Eggs</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
function exportTableToCSV(filename) {
  const csv = [];
  const rows = document.querySelectorAll("#clutchTable tr");
  rows.forEach(row => {
    const cols = row.querySelectorAll("td, th");
    const rowData = [];
    cols.forEach(col => rowData.push('"' + col.innerText + '"'));
    csv.push(rowData.join(","));
  });
  const csvBlob = new Blob([csv.join("\n")], { type: 'text/csv' });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(csvBlob);
  link.download = filename;
  link.click();
}
</script>
