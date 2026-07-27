<?php
require_once 'includes/db.php';
require_once 'auth/auth_check.php'; // session is started here
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'includes/alerts.php';

// Connect to database
$conn = new mysqli("localhost", "root", "", "aslb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Bird Stats
$totalBirds = $conn->query("SELECT COUNT(*) FROM birds")->fetch_row()[0];
$maleBirds = $conn->query("SELECT COUNT(*) FROM birds WHERE gender='Male'")->fetch_row()[0];
$femaleBirds = $conn->query("SELECT COUNT(*) FROM birds WHERE gender='Female'")->fetch_row()[0];
$acquiredBirds = $conn->query("SELECT COUNT(*) FROM birds WHERE origin='Purchased'")->fetch_row()[0];
$bredBirds = $conn->query("SELECT COUNT(*) FROM birds WHERE origin='Hatched'")->fetch_row()[0];
$soldBirds = $conn->query("SELECT COUNT(*) FROM birds WHERE status='Sold'")->fetch_row()[0];

// Breeding Stats
$totalEggs = $conn->query("SELECT COUNT(*) FROM egg")->fetch_row()[0];
$hatchedEggs = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Hatched'")->fetch_row()[0];
$laidEggs = $conn->query("SELECT COUNT(*) FROM egg WHERE status='laid'")->fetch_row()[0];
$deadEggs = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Dead in Shell'")->fetch_row()[0];
$unfertileEggs = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Unfertile'")->fetch_row()[0];
$brokenEggs = $conn->query("SELECT COUNT(*) FROM egg WHERE status='Broken'")->fetch_row()[0];
$totalDead = $deadEggs + $unfertileEggs + $brokenEggs;
$successRate = ($hatchedEggs + $totalDead) > 0 ? round(($hatchedEggs / ($hatchedEggs + $totalDead)) * 100, 1) : 0;

// Active Pairs
$activePairs = $conn->query("SELECT COUNT(*) FROM clutch WHERE status='Active'")->fetch_row()[0];

// Financials
$totalRevenue = $conn->query("SELECT IFNULL(SUM(sale_price), 0) FROM sales")->fetch_row()[0];
$purchaseCost = $conn->query("SELECT IFNULL(SUM(cost), 0) FROM birds WHERE origin='Purchased'")->fetch_row()[0];
$feedStock = $conn->query("SELECT IFNULL(SUM(quantity), 0) FROM feed_stock")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ASLB Dashboard - Enhanced</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --primary-accent: #4f46e5;
    --text-primary: #1e293b;
    --text-secondary: #475569;
    --bg-secondary: rgba(240, 236, 236, 0.95);
    --border-primary: rgba(148,163,184,0.2);
    --radius-md: 12px;
    --shadow-soft: 0 4px 6px -1px rgba(0,0,0,0.1),0 2px 4px -1px rgba(0,0,0,0.06);
    --transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
}

body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background-image: url('image/download.jpeg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: #222;
}

.container { max-width: 1400px; margin: 0 auto; padding: 0 24px; }

.dashboard-header { text-align: center; margin: 3rem 0 4rem; position: relative; }
.dashboard-title { font-size: clamp(2.5rem,5vw,3.5rem); font-weight: 800; color: var(--text-primary); margin-bottom: 1rem; letter-spacing: -0.02em; }
.dashboard-title .title-icon { display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; background: var(--primary-accent); border-radius: var(--radius-md); margin-right: 1rem; }
.dashboard-title .title-icon i { color: white; font-size: 1.8rem; }

.section-heading { font-size: 1.8rem; font-weight: 700; color: var(--text-primary); margin: 4rem 0 2.5rem; display: flex; align-items: center; gap: 16px; }
.section-icon { display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(79,70,229,0.1); border-radius: var(--radius-md); }
.section-icon i { color: var(--primary-accent); font-size: 1.3rem; }

.stats-container { display: grid; grid-template-columns: repeat(auto-fit,minmax(380px,1fr)); gap: 2rem; margin-bottom: 4rem; }
.stat-block { background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: var(--radius-md); padding: 2.5rem; box-shadow: var(--shadow-soft); transition: var(--transition); position: relative; }
.stat-block-header { display: flex; align-items: center; gap: 16px; margin-bottom: 2rem; }
.stat-block-icon { display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: var(--radius-md); }
.stat-block-icon i { color: white; font-size: 1.5rem; }
.stat-block-title { font-size: 1.4rem; font-weight: 600; color: var(--text-primary); }
.stat-line { display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; font-size: 1rem; color: var(--text-secondary); background: transparent; border-radius: var(--radius-md); border: 1px solid var(--border-primary); transition: var(--transition); }
.stat-line:hover { background: transparent; color: var(--text-primary); transform: translateX(4px); }

.quick-container { display: grid; grid-template-columns: repeat(auto-fit,minmax(350px,1fr)); gap: 2rem; }
.quick-card { background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: var(--radius-md); padding: 2.5rem; box-shadow: var(--shadow-soft); transition: var(--transition); }
.quick-card-header { display: flex; align-items: center; gap: 16px; margin-bottom: 2rem; }
.quick-card-icon { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: var(--radius-md); background: var(--primary-accent); color: white; }
.quick-card-title { font-size: 1.3rem; font-weight: 600; color: var(--text-primary); margin: 0; }
.quick-card ul { list-style: none; padding: 0; margin: 0; }
.quick-card ul li { margin-bottom: 4px; }
.quick-card ul li a { display: flex; align-items: center; gap: 12px; padding: 14px 16px; color: var(--text-secondary); text-decoration: none; border-radius: var(--radius-md); font-weight: 500; font-size: 0.95rem; border: 1px solid transparent; transition: var(--transition); background: transparent; }
.quick-card ul li a:hover { background: transparent; color: var(--primary-accent); transform: translateX(4px); border-color: var(--primary-accent); box-shadow: none; }
.quick-card ul li a i { font-size: 1rem; width: 20px; text-align: center; }

.quick-card ul li a.text-danger:hover { background: transparent; color: #ef4444; border-color: #ef4444; box-shadow: none; }

@media (max-width: 768px) { 
    .stats-container, .quick-container { grid-template-columns: 1fr; gap: 1.5rem; }
    .dashboard-title { font-size: 2.2rem; }
}
</style>
</head>
<body>

<div class="container">
    

    <!-- System Overview -->
    <div class="section-heading">
        <div class="section-icon"><i class="fas fa-tachometer-alt"></i></div>
        System Overview
    </div>

    <!-- Stats -->
    <div class="stats-container">
        <!-- Bird Stats -->
        <div class="stat-block">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fas fa-dove"></i></div>
                <h3 class="stat-block-title">Bird Population</h3>
            </div>
            <div class="stat-line"><span>Total Registered Birds</span><span><?= $totalBirds ?></span></div>
            <div class="stat-line"><span>Male Bird Population</span><span><?= $maleBirds ?></span></div>
            <div class="stat-line"><span>Female Bird Population</span><span><?= $femaleBirds ?></span></div>
            <div class="stat-line"><span>Purchased Birds</span><span><?= $acquiredBirds ?></span></div>
            <div class="stat-line"><span>Birds Hatched Internally</span><span><?= $bredBirds ?></span></div>
            <div class="stat-line"><span>Successfully Sold</span><span><?= $soldBirds ?></span></div>
        </div>

        <!-- Breeding Stats -->
        <div class="stat-block">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fas fa-egg"></i></div>
                <h3 class="stat-block-title">Breeding Analytics</h3>
            </div>
            <div class="stat-line"><span>Total Egg Details</span><span><?= $totalEggs ?></span></div>
            <div class="stat-line"><span>Total Hatched Chicks</span><span><?= $hatchedEggs ?></span></div>
            <div class="stat-line"><span>Total Eggs Laid</span><span><?= $laidEggs ?></span></div>
            <div class="stat-line"><span>Eggs Not Hatched</span><span><?= $totalDead ?></span></div>
            <div class="stat-line"><span>Hatching Rate (%)</span><span><?= $successRate ?>%</span></div>
            <div class="stat-line"><span>Active Breeding Pairs</span><span><?= $activePairs ?></span></div>
        </div>

        <!-- Financial Stats -->
        <div class="stat-block">
            <div class="stat-block-header">
                <div class="stat-block-icon"><i class="fas fa-chart-pie"></i></div>
                <h3 class="stat-block-title">Financial Overview</h3>
            </div>
            <div class="stat-line"><span>Total Income</span><span>₹<?= number_format($totalRevenue) ?></span></div>
            <div class="stat-line"><span>Total Expenses</span><span>₹<?= number_format($purchaseCost) ?></span></div>
            <div class="stat-line"><span>Total Feed Expenses</span><span>₹<?= number_format($feedStock * 20) ?>*</span></div>
            <div class="stat-line"><span>Available Feed Stock</span><span><?= number_format($feedStock, 1) ?> kg</span></div>
        </div>
    </div>



<?php require_once 'includes/footer.php'; ?>
</body>
</html>
