<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Filter parameters
$origin = $_GET['origin'] ?? '';
$gender = $_GET['gender'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM birds WHERE 1";
$params = [];

if ($origin) {
    $sql .= " AND origin = ?";
    $params[] = $origin;
}
if ($gender) {
    $sql .= " AND gender = ?";
    $params[] = $gender;
}
if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY bird_id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$birds = $stmt->fetchAll();
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary font-weight-bold">Bird Register Report</h4>
        <div>
            <button class="btn btn-outline-secondary btn-sm" onclick="printReport()">🖨️ Print Report</button>
            <a href="export_birds_csv.php" class="btn btn-outline-success btn-sm">📤 Export to CSV</a>
        </div>
    </div>

    <form method="get" class="mb-3">
        <div class="form-row">
            <div class="col-md-2">
                <select name="origin" class="form-control form-control-sm">
                    <option value="">All Origins</option>
                    <option value="Hatched" <?= $origin == 'Hatched' ? 'selected' : '' ?>>Hatched</option>
                    <option value="Purchased" <?= $origin == 'Purchased' ? 'selected' : '' ?>>Purchased</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="gender" class="form-control form-control-sm">
                    <option value="">All Genders</option>
                    <option value="Male" <?= $gender == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $gender == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-control form-control-sm">
                    <option value="">All Status</option>
                    <option value="Alive" <?= $status == 'Alive' ? 'selected' : '' ?>>Alive</option>
                    <option value="Sold" <?= $status == 'Sold' ? 'selected' : '' ?>>Sold</option>
                    <option value="Deceased" <?= $status == 'Deceased' ? 'selected' : '' ?>>Deceased</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-info">🔍 Filter</button>
                <a href="report_birds.php" class="btn btn-sm btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <?php if (count($birds) > 0): ?>
        <div id="reportContent" class="table-responsive">
            <table class="table table-bordered table-striped table-hover small">
                <thead class="thead-light">
                    <tr>
                        <th>Bird ID</th>
                        <th>Species</th>
                        <th>Type</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>Ring No.</th>
                        <th>Ring Colour</th>
                        <th>DNA Card</th>
                        <th>Cost (₹)</th>
                        <th>Source</th>
                        <th>Origin</th>
                        <th>Status</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($birds as $bird): ?>
                        <tr>
                            <td><?= htmlspecialchars($bird['bird_id']) ?></td>
                            <td><?= htmlspecialchars($bird['species_name']) ?></td>
                            <td><?= htmlspecialchars($bird['bird_type']) ?></td>
                            <td><?= htmlspecialchars($bird['gender']) ?></td>
                            <td><?= $bird['date_of_birth'] ? date('d-m-Y', strtotime($bird['date_of_birth'])) : '' ?></td>
                            <td><?= htmlspecialchars($bird['ring_number']) ?></td>
                            <td><?= htmlspecialchars($bird['ring_colour']) ?></td>
                            <td><?= htmlspecialchars($bird['dna_card_number']) ?></td>
                            <td><?= $bird['cost'] !== null ? '₹' . number_format($bird['cost'], 2) : '-' ?></td>
                            <td><?= htmlspecialchars($bird['source'] ?? '-') ?></td>
                            <td><?= $bird['origin'] ?></td>
                            <td><?= $bird['status'] ?></td>
                            <td><?= date('d-m-Y', strtotime($bird['registered_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No bird records found.</div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
function printReport() {
    const content = document.getElementById("reportContent").innerHTML;
    const printWindow = window.open('', '', 'width=900,height=650');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print Bird Report</title>
            <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
            <style>body { font-size: 12px; padding: 20px; }</style>
        </head>
        <body>
            <h4 class="text-center">ASLB Bird Register Report</h4>
            ${content}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
</script>
