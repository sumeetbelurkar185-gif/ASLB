<?php
// reports/report_feed.php
require_once(__DIR__ . '/../includes/db.php');
require_once(__DIR__ . '/../auth/auth_check.php');
require_once(__DIR__ . '/../includes/header.php');
require_once(__DIR__ . '/../includes/navbar.php');

// Get filters
$feed_type = $_GET['feed_type'] ?? '';
$supplier = $_GET['supplier'] ?? '';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

// Build dynamic SQL
$sql = "SELECT * FROM feed_stock WHERE 1=1";
$params = [];

if (!empty($feed_type)) {
    $sql .= " AND feed_type LIKE :feed_type";
    $params['feed_type'] = "%$feed_type%";
}
if (!empty($supplier)) {
    $sql .= " AND supplier_name LIKE :supplier";
    $params['supplier'] = "%$supplier%";
}
if (!empty($from_date)) {
    $sql .= " AND purchase_date >= :from_date";
    $params['from_date'] = $from_date;
}
if (!empty($to_date)) {
    $sql .= " AND purchase_date <= :to_date";
    $params['to_date'] = $to_date;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h3 class="mb-4 text-center">Feed Stock Report</h3>

    <!-- Filter Form -->
    <form class="row g-3 mb-4" method="GET" action="">
        <div class="col-md-3">
            <input type="text" name="feed_type" class="form-control" placeholder="Feed Type" value="<?= htmlspecialchars($feed_type) ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="supplier" class="form-control" placeholder="Supplier Name" value="<?= htmlspecialchars($supplier) ?>">
        </div>
        <div class="col-md-2">
            <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
        </div>
        <div class="col-md-2">
            <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button>
        </div>
    </form>

    <!-- Results Table -->
    <div class="table-responsive bg-white shadow rounded p-3">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Feed Type</th>
                    <th>Quantity</th>
                    <th>Unit Price (₹)</th>
                    <th>Total Cost (₹)</th>
                    <th>Purchase Date</th>
                    <th>Supplier</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                $total_quantity = 0;
                $total_cost = 0;
                foreach ($result as $row):
                    $cost = $row['quantity'] * $row['unit_price'];
                    $total_quantity += $row['quantity'];
                    $total_cost += $cost;
                ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['feed_type']) ?></td>
                    <td><?= number_format($row['quantity'], 2) ?></td>
                    <td><?= number_format($row['unit_price'], 2) ?></td>
                    <td><?= number_format($cost, 2) ?></td>
                    <td><?= htmlspecialchars($row['purchase_date']) ?></td>
                    <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                    <td><?= htmlspecialchars($row['remarks']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-light">
                <tr>
                    <th colspan="2">Total</th>
                    <th><?= number_format($total_quantity, 2) ?> units</th>
                    <th></th>
                    <th>₹ <?= number_format($total_cost, 2) ?></th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="text-end mt-3">
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>
</div>

<?php require_once("../includes/footer.php"); ?>
