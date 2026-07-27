<?php
require_once 'includes/db.php';
require_once 'auth/auth_check.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'includes/alerts.php';

// DB connection
$conn = new mysqli("localhost", "root", "", "aslb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =====================
   DASHBOARD STATISTICS
===================== */

// Bird Stats
$totalBirds     = $conn->query("SELECT COUNT(*) FROM birds")->fetch_row()[0];
$maleBirds      = $conn->query("SELECT COUNT(*) FROM birds WHERE gender='Male'")->fetch_row()[0];
$femaleBirds    = $conn->query("SELECT COUNT(*) FROM birds WHERE gender='Female'")->fetch_row()[0];
$acquiredBirds  = $conn->query("SELECT COUNT(*) FROM birds WHERE origin='Purchased'")->fetch_row()[0];
$bredBirds      = $conn->query("SELECT COUNT(*) FROM birds WHERE origin='Hatched'")->fetch_row()[0];
$soldBirds      = $conn->query("SELECT COUNT(*) FROM birds WHERE status='Sold'")->fetch_row()[0];

// Breeding Stats
$totalEggs      = $conn->query("SELECT COUNT(*) FROM egg")->fetch_row()[0];
$hatchedEggs    = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Hatched'")->fetch_row()[0];
$laidEggs       = $conn->query("SELECT COUNT(*) FROM egg WHERE status='laid'")->fetch_row()[0];
$deadEggs       = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Dead in Shell'")->fetch_row()[0];
$unfertileEggs  = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Unfertile'")->fetch_row()[0];
$brokenEggs     = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Broken'")->fetch_row()[0];

$totalDead = $deadEggs + $unfertileEggs + $brokenEggs;
$successRate = ($hatchedEggs + $totalDead) > 0 
    ? round(($hatchedEggs / ($hatchedEggs + $totalDead)) * 100, 1) 
    : 0;

$activePairs = $conn->query("SELECT COUNT(*) FROM clutch WHERE status='Active'")->fetch_row()[0];

// Financials
$totalRevenue = $conn->query("SELECT IFNULL(SUM(sale_price), 0) FROM sales")->fetch_row()[0];
$purchaseCost = $conn->query("SELECT IFNULL(SUM(cost), 0) FROM birds WHERE origin='Purchased'")->fetch_row()[0];
$feedStock    = $conn->query("SELECT IFNULL(SUM(quantity), 0) FROM feed_stock")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ASLB Dashboard</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --blue: #2563eb;
    --green: #16a34a;
    --orange: #f59e0b;
    --glass: rgba(255,255,255,0.18);
    --shadow: 0 20px 40px rgba(0,0,0,0.25);
}



body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: url("/ASLB/assets/img/system.jpg") center / cover fixed no-repeat;
}


/* Dark overlay */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.30);
    z-index: -1;
}

.container {
    max-width: 1400px;
    margin: auto;
    padding: 30px;
}

/* System Bar */
.system-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    margin-bottom: 25px;
}

.badge {
    padding: 6px 14px;
    border-radius: 20px;
    background: #22c55e;
    font-size: 0.8rem;
    font-weight: 600;
}

/* Section Heading */
.section-heading {
    font-size: 1.9rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 14px;
}

/* Cards Grid */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
    gap: 2rem;
}

/* Card */
.stat-block {
    background: var(--glass);
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.25);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,0.3);
    transition: 0.3s ease;
}


.stat-block:hover {
    transform: translateY(-6px);
}

/* Card Header */
.stat-block:hover .stat-block-icon {
    transform: scale(1.08) rotate(3deg);
    box-shadow: 
        inset 0 0 0 1px rgba(255,255,255,0.45),
        0 12px 28px rgba(0,0,0,0.35);
}


.stat-block-icon {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    font-size: 1.4rem;
    color: white;
    background: linear-gradient(135deg, #ffffff33, #ffffff10);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 
        inset 0 0 0 1px rgba(255,255,255,0.35),
        0 8px 18px rgba(0,0,0,0.25);
    transition: 0.3s ease;
}
.stat-block-icon i {
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
}


.card-birds .stat-block-icon {
    background: linear-gradient(135deg, #3b82f6, #1e40af);
}

.card-breeding .stat-block-icon {
    background: linear-gradient(135deg, #22c55e, #166534);
}

.card-finance .stat-block-icon {
    background: linear-gradient(135deg, #f59e0b, #92400e);
}


.stat-block-title,
.stat-line span {
    color: #0f172a;
    font-weight: 600;
}

/* Lines */
.stat-line {
    display: flex;
    justify-content: space-between;
    padding: 14px 18px;
    margin-bottom: 10px;
    border-radius: 12px;
    background: rgba(255,255,255,0.15);
    font-size: 0.95rem;
    color: #0f172a;
    backdrop-filter: blur(6px);
}


.stat-line span:last-child {
    font-weight: 600;
}

@media (max-width: 768px) {
    .stats-container {
        grid-template-columns: 1fr;
    }
}
</style>
</head>


<body>

<div class="container">

    <!-- System Info -->
    <div class="system-bar">
        
        <div>
            <span class="badge">System Active</span>
            <small style="margin-left   :10px;">
                Last Updated: <?= date("d M Y, h:i A"); ?>
            </small>
        </div>
    </div>

    <!-- Overview -->
    <div class="section-heading">
        <i class="fa-solid fa-gauge-high"></i> System Overview
    </div>

    <div class="stats-container">

        <!-- Birds -->
        <div class="stat-block card-birds">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fa-solid fa-feather-pointed"></i></div>
                <div class="stat-block-title">Bird Population</div>
            </div>
            <div class="stat-line"><span>Total Birds</span><span><?= $totalBirds ?></span></div>
            <div class="stat-line"><span>Male Birds</span><span><?= $maleBirds ?></span></div>
            <div class="stat-line"><span>Female Birds</span><span><?= $femaleBirds ?></span></div>
            <div class="stat-line"><span>Purchased Birds</span><span><?= $acquiredBirds ?></span></div>
            <div class="stat-line"><span>Hatched Internally</span><span><?= $bredBirds ?></span></div>
            <div class="stat-line"><span>Sold Birds</span><span><?= $soldBirds ?></span></div>
        </div>

        <!-- Breeding -->
        <div class="stat-block card-breeding">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fas fa-egg"></i></div>
                <div class="stat-block-title">Breeding Analytics</div>
            </div>
            <div class="stat-line"><span>Total Eggs</span><span><?= $totalEggs ?></span></div>
            <div class="stat-line"><span>Hatched Chicks</span><span><?= $hatchedEggs ?></span></div>
            <div class="stat-line"><span>Eggs Laid</span><span><?= $laidEggs ?></span></div>
            <div class="stat-line"><span>Eggs Failed</span><span><?= $totalDead ?></span></div>
            <div class="stat-line"><span>Hatching Rate</span><span><?= $successRate ?>%</span></div>
            <div class="stat-line"><span>Active Pairs</span><span><?= $activePairs ?></span></div>
        </div>

        <!-- Finance -->
        <div class="stat-block card-finance">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="stat-block-title">Financial Overview</div>
            </div>
            <div class="stat-line"><span>Total Income</span><span>₹<?= number_format($totalRevenue) ?></span></div>
            <div class="stat-line"><span>Total Expenses</span><span>₹<?= number_format($purchaseCost) ?></span></div>
            <div class="stat-line"><span>Feed Expense*</span><span>₹<?= number_format($feedStock * 20) ?></span></div>
            <div class="stat-line"><span>Feed Stock</span><span><?= number_format($feedStock,1) ?> kg</span></div>
        </div>
        <div class="stat-block card-finance">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fas fa-chart-line"></i></div>
           <h4 class="quick-card-title">Analytics & Reports</h4>
                </div>
                <div>
                    <a class="stat-line" href="reports/report_birds.php">Registered Bird Details Report</a>
                    <a class="stat-line" href="reports/report_feed.php">Feed Expense & Usage Report</a>
                    <a class="stat-line" href="reports/report_sales.php">Bird Sales Report</a>
                    <a class="stat-line" href="reports/report_eggs.php">Complete Breeding Cycle Report</a>
            </div>

    </div>

</div>
<?php require_once 'includes/footer.php'; ?>

</body>
</html>
