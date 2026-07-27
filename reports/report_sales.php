<?php
// reports/report_sales.php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

$stmt = $pdo->query("SELECT s.*, b.species_name, b.bird_type, b.gender, b.ring_number FROM sales s
                      JOIN birds b ON s.bird_id = b.bird_id
                      ORDER BY s.sale_date DESC");
$sales = $stmt->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4 text-primary font-weight-bold">Bird Sales Report</h4>

  <div class="mb-3">
    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">🖨️ Print Report</button>
    <button class="btn btn-outline-success btn-sm" onclick="exportTableToCSV('bird_sales.csv')">📤 Export CSV</button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover small" id="salesTable">
      <thead class="thead-light">
        <tr>
          <th>#</th>
          <th>Bird ID</th>
          <th>Species</th>
          <th>Type</th>
          <th>Gender</th>
          <th>Ring No.</th>
          <th>Sale Date</th>
          <th>Price (₹)</th>
          <th>Buyer</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; foreach ($sales as $sale): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($sale['bird_id']) ?></td>
            <td><?= htmlspecialchars($sale['species_name']) ?></td>
            <td><?= htmlspecialchars($sale['bird_type']) ?></td>
            <td><?= htmlspecialchars($sale['gender']) ?></td>
            <td><?= htmlspecialchars($sale['ring_number']) ?></td>
            <td><?= date('d-m-Y', strtotime($sale['sale_date'])) ?></td>
            <td><?= number_format($sale['sale_price'], 2) ?></td>
            <td><?= htmlspecialchars($sale['buyer_name']) ?></td>
            <td><?= nl2br(htmlspecialchars($sale['notes'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
function exportTableToCSV(filename) {
  const rows = document.querySelectorAll("#salesTable tr");
  const csv = Array.from(rows).map(row => {
    return Array.from(row.querySelectorAll("td, th"))
                .map(col => `"${col.innerText.replace(/"/g, '""')}"`).join(",");
  });

  const csvData = new Blob([csv.join("\n")], { type: 'text/csv' });
  const tempLink = document.createElement('a');
  tempLink.href = URL.createObjectURL(csvData);
  tempLink.download = filename;
  document.body.appendChild(tempLink);
  tempLink.click();
  document.body.removeChild(tempLink);
}
</script>
