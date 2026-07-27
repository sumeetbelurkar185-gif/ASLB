<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$bird = $father = $mother = null;
$siblings = [];

$allBirds = $pdo->query("SELECT bird_id, species_name FROM birds ORDER BY bird_id")->fetchAll();

if (!empty($_GET['bird_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM birds WHERE bird_id=?");
    $stmt->execute([$_GET['bird_id']]);
    $bird = $stmt->fetch();

    if ($bird && $bird['clutch_id']) {

        $stmt = $pdo->prepare("SELECT * FROM clutch WHERE clutch_id=?");
        $stmt->execute([$bird['clutch_id']]);
        $clutch = $stmt->fetch();

        if (!empty($clutch['father_bird_id'])) {
            $stmt = $pdo->prepare("SELECT * FROM birds WHERE bird_id=?");
            $stmt->execute([$clutch['father_bird_id']]);
            $father = $stmt->fetch();
        }

        if (!empty($clutch['mother_bird_id'])) {
            $stmt = $pdo->prepare("SELECT * FROM birds WHERE bird_id=?");
            $stmt->execute([$clutch['mother_bird_id']]);
            $mother = $stmt->fetch();
        }

        $stmt = $pdo->prepare("SELECT * FROM birds WHERE clutch_id=? AND bird_id!=?");
        $stmt->execute([$bird['clutch_id'], $bird['bird_id']]);
        $siblings = $stmt->fetchAll();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Bird Family Tree</title>

<style>
/* KEEPING YOUR BACKGROUND */
body {
    background: url("/ASLB/assets/img/parot3") center/cover fixed no-repeat;
    font-family: 'Inter', sans-serif;
    color: #fff;
}
/* BIRD SELECT CARD */

.bird-select-card{
width:320px;
padding:20px;
border-radius:12px;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(10px);
border:1px solid rgba(255,255,255,0.15);
box-shadow:0 6px 20px rgba(0,0,0,0.25);
font-family:'Poppins',sans-serif;
margin-bottom:20px;
}

/* LABEL */

.bird-select-card label{
display:block;
color:#fff;
font-size:14px;
margin-bottom:8px;
font-weight:500;
}

/* SELECT BOX */

.bird-select-card select{
width:100%;
padding:10px;
border-radius:8px;
border:none;
background:rgba(255,255,255,0.15);
color:#fff;
font-size:14px;
outline:none;
backdrop-filter:blur(6px);
cursor:pointer;
transition:0.3s;
}

/* SELECT HOVER */

.bird-select-card select:hover{
background:rgba(255,255,255,0.25);
}

/* OPTIONS */

.bird-select-card select option{
background:#222;
color:#fff;
}
.container {
    max-width: 1200px;
    margin: auto;
    padding: 40px;
}

/* TREE LAYOUT */
.stage {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 40px;
}

.parents {
    display: flex;
    gap: 220px;
}

.siblings {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
    justify-content: center;
}

/* FLIP CARD (SQUARE) */
.flip-card {
    width: 200px;
    height: 200px;
    perspective: 1000px;
}

.flip-inner {
    width: 100%;
    height: 100%;
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.9s ease;
}

.flip-card:hover .flip-inner {
    transform: rotateY(180deg);
}

.flip-front,
.flip-back {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 18px; /* 🔥 SQUARE CARD */
    backface-visibility: hidden;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(12px);
    border: 2px solid #ffd369;
    text-align: center;
    padding: 16px;
}

.flip-front h4 {
    color: #ffd369;
    margin: 0;
}

.flip-front span {
    font-size: 13px;
}

.flip-back {
    transform: rotateY(180deg);
    font-size: 12px;
    line-height: 1.6;
}

.flip-back span {
    color: #ffd369;
}

/* CENTER BIRD HIGHLIGHT */
.center .flip-front,
.center .flip-back {
    border-color: #00eaff;
    box-shadow: 0 0 30px rgba(0,234,255,0.8);
}

/* CONNECTING LINES */
.line {
    width: 4px;
    height: 60px;
    background: linear-gradient(#ffd369, transparent);
}

/* ENTRY ANIMATION */
.node {
    opacity: 0;
    transform: scale(0.5);
}

.show {
    animation: pop 0.9s ease forwards;
}

@keyframes pop {
    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
</head>

<body>

<div class="container">

<div class="bird-select-card">

<form method="GET">

<label>Select Bird</label>

<select name="bird_id" onchange="this.form.submit()">

<option value="">Select Bird</option>

<?php foreach ($allBirds as $b): ?>

<option value="<?= $b['bird_id']; ?>" 
<?= ($_GET['bird_id'] ?? '') == $b['bird_id'] ? 'selected' : '' ?>>

<?= $b['bird_id']; ?> - <?= $b['species_name']; ?>

</option>

<?php endforeach; ?>

</select>

</form>

</div>

<?php if ($bird): ?>

<div class="stage">

<!-- PARENTS -->
<div class="parents">

<?php if ($father): ?>
<div class="flip-card node parent">
<div class="flip-inner">

<div class="flip-front">
<h4><?= $father['bird_id']; ?></h4>
<span>Father</span>
</div>

<div class="flip-back">
<span>DNA:</span> <?= $father['dna_card_number']; ?><br>
<span>Ring:</span> <?= $father['ring_number']; ?><br>
<span>Colour:</span> <?= $father['ring_colour']; ?><br>
<span>Gender:</span> <?= $father['gender']; ?><br>
<span>Status:</span> <?= $father['status']; ?>
</div>

</div>
</div>
<?php endif; ?>

<?php if ($mother): ?>
<div class="flip-card node parent">
<div class="flip-inner">

<div class="flip-front">
<h4><?= $mother['bird_id']; ?></h4>
<span>Mother</span>
</div>

<div class="flip-back">
<span>DNA:</span> <?= $mother['dna_card_number']; ?><br>
<span>Ring:</span> <?= $mother['ring_number']; ?><br>
<span>Colour:</span> <?= $mother['ring_colour']; ?><br>
<span>Gender:</span> <?= $mother['gender']; ?><br>
<span>Status:</span> <?= $mother['status']; ?>
</div>

</div>
</div>
<?php endif; ?>

</div>

<div class="line"></div>

<!-- SELECTED BIRD -->
<div class="flip-card node center">
<div class="flip-inner">

<div class="flip-front">
<h4><?= $bird['bird_id']; ?></h4>
<span><?= $bird['species_name']; ?></span>
</div>

<div class="flip-back">
<span>DNA:</span> <?= $bird['dna_card_number']; ?><br>
<span>Ring:</span> <?= $bird['ring_number']; ?><br>
<span>Colour:</span> <?= $bird['ring_colour']; ?><br>
<span>Gender:</span> <?= $bird['gender']; ?><br>
<span>Origin:</span> <?= $bird['origin']; ?>
</div>

</div>
</div>

<div class="line"></div>

<!-- SIBLINGS -->
<div class="siblings">
<?php foreach ($siblings as $sib): ?>
<div class="flip-card node sibling">
<div class="flip-inner">

<div class="flip-front">
<h4><?= $sib['bird_id']; ?></h4>
<span>Sibling</span>
</div>

<div class="flip-back">
<span>DNA:</span> <?= $sib['dna_card_number']; ?><br>
<span>Ring:</span> <?= $sib['ring_number']; ?><br>
<span>Colour:</span> <?= $sib['ring_colour']; ?><br>
<span>Gender:</span> <?= $sib['gender']; ?>
</div>

</div>
</div>
<?php endforeach; ?>
</div>

</div>
<?php endif; ?>

</div>

<script>
document.querySelectorAll('.node').forEach((el,i)=>{
    setTimeout(()=>el.classList.add('show'), i*300);
});
</script>

</body>
</html>