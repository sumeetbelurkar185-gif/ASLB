<?php
// forms/process_food_stock.php
require_once(__DIR__ . '/../includes/db.php');
require_once(__DIR__ . '/../auth/auth_check.php');

// Fetch and sanitize input
$feed_type = trim($_POST['feed_type'] ?? '');
$quantity = floatval($_POST['quantity'] ?? 0);
$unit_price = isset($_POST['unit_price']) ? floatval($_POST['unit_price']) : null;
$purchase_date = $_POST['purchase_date'] ?? '';
$supplier_name = trim($_POST['supplier_name'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');

// Validate required fields
$errors = [];

if (empty($feed_type)) {
    $errors[] = "Feed Type is required.";
}
if ($quantity <= 0) {
    $errors[] = "Quantity must be greater than 0.";
}
if (empty($purchase_date)) {
    $errors[] = "Purchase Date is required.";
}

if (!empty($errors)) {
    $error_msg = urlencode(implode("<br>", $errors));
    header("Location: form_food_stock.php?error=$error_msg");
    exit();
}

// Insert into database
$sql = "INSERT INTO feed_stock (feed_type, quantity, unit_price, purchase_date, supplier_name, remarks) 
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sddsss", $feed_type, $quantity, $unit_price, $purchase_date, $supplier_name, $remarks);

if ($stmt->execute()) {
    $success_msg = urlencode("Feed stock entry recorded successfully.");
    header("Location: form_food_stock.php?success=$success_msg");
} else {
    $error_msg = urlencode("Database error. Entry not saved.");
    header("Location: form_food_stock.php?error=$error_msg");
}

$stmt->close();
$conn->close();
?>
