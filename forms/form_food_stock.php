<?php
// forms/form_food_stock.php
require_once(__DIR__ . '/../includes/db.php');
require_once(__DIR__ . '/../auth/auth_check.php');
require_once(__DIR__ . '/../includes/header.php');
require_once(__DIR__ . '/../includes/navbar.php');
?>
<link rel="stylesheet" href="../assets/css/global.css">

<div class="container mt-4">
    <div class="card animate-fade">
    <h3 class="text-center mb-4">Add Bird Feed Stock Entry</h3>

    <?php include_once("../includes/alerts.php"); ?>

    <form action="process_food_stock.php" method="POST">

        <div class="form-group">
            <label for="feed_type">Feed Type <span class="text-danger">*</span></label>
            <input type="text" name="feed_type" id="feed_type" class="form-control" required placeholder="e.g., Sunflower Seeds">
        </div>

        <div class="form-group">
            <label for="quantity">Quantity (Units) <span class="text-danger">*</span></label>
            <input type="number" name="quantity" id="quantity" step="0.01" class="form-control" required placeholder="e.g., 10.5">
        </div>

        <div class="form-group">
            <label for="unit_price">Unit Price (₹)</label>
            <input type="number" name="unit_price" id="unit_price" step="0.01" class="form-control" placeholder="Optional">
        </div>

        <div class="form-group">
            <label for="purchase_date">Purchase Date <span class="text-danger">*</span></label>
            <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label for="supplier_name">Supplier Name</label>
            <input type="text" name="supplier_name" id="supplier_name" class="form-control" placeholder="Optional">
        </div>

        <div class="form-group">
            <label for="remarks">Remarks</label>
            <textarea name="remarks" id="remarks" class="form-control" rows="3" placeholder="Any notes..."></textarea>
        </div>

        <button type="submit" class="btn btn-success btn-block">
            <i class="fas fa-save"></i> Save Feed Stock Entry
        </button>
    </form>
</div>
</div>


<?php require_once("../includes/footer.php"); ?>
