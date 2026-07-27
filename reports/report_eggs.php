<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

$filterClutch = $_GET['clutch_id'] ?? '';

if ($filterClutch) {
    $stmt = $pdo->prepare("SELECT e.egg_id, e.clutch_id, e.egg_number, e.laid_date, e.status, c.species_name
                            FROM egg e
                            JOIN clutch c ON e.clutch_id = c.clutch_id
                            WHERE e.clutch_id = ?
                            ORDER BY e.egg_number ASC");
    $stmt->execute([$filterClutch]);
    $eggs = $stmt->fetchAll();
    $pageTitle = "Egg Report for Clutch: $filterClutch";
} else {
    $stmt = $pdo->query("SELECT e.egg_id, e.clutch_id, e.egg_number, e.laid_date, e.status, c.species_name
                          FROM egg e
                          JOIN clutch c ON e.clutch_id = c.clutch_id
                          ORDER BY e.clutch_id ASC, e.egg_number ASC");
    $eggs = $stmt->fetchAll();
    $pageTitle = "Egg Register Report";
}
?>

<div class="container mt-5">
  <h4 class="mb-4 text-primary font-weight-bold"><?= $pageTitle ?></h4>

  <div class="mb-3">
    <a href="#" onclick="window.print()" class="btn btn-outline-secondary btn-sm">🖨️ Print</a>
    <a href="#" class="btn btn-outline-success btn-sm" onclick="exportTableToCSV('egg_report.csv')">📤 Export CSV</a>
    <?php if ($filterClutch): ?>
      <a href="report_eggs.php" class="btn btn-outline-dark btn-sm">🔙 Back to All Eggs</a>
    <?php endif; ?>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-sm table-hover" id="eggTable">
      <thead class="thead-light">
        <tr>
          <th>#</th>
          <th>Egg ID</th>
          <th>Clutch ID</th>
          <th>Species</th>
          <th>Egg No</th>
          <th>Laying Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; foreach ($eggs as $egg): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($egg['egg_id']) ?></td>
          <td><?= htmlspecialchars($egg['clutch_id']) ?></td>
          <td><?= htmlspecialchars($egg['species_name']) ?></td>
          <td><?= htmlspecialchars($egg['egg_number']) ?></td>
          <td><?= date('d-m-Y', strtotime($egg['laid_date'])) ?></td>
          <td><?= htmlspecialchars($egg['status']) ?></td>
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
  const rows = document.querySelectorAll("#eggTable tr");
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
