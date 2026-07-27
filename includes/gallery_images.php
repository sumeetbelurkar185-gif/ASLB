<?php
$type = $_GET['type'] ?? '';

$birdNames = [
    'lovebird' => 'Love Birds',
    'budgie' => 'Budgerigar',
    'cockatiel' => 'Cockatiel',
    'finch' => 'Finch'
];

if (!array_key_exists($type, $birdNames)) {
    die("Invalid Bird Type");
}

$folder = "../images/gallery/$type/";
$images = glob($folder . "*.{jpg,png,jpeg}", GLOB_BRACE);

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $birdNames[$type] ?> Gallery</title>

    <style>
        body {
            background: #000;
            font-family: 'Poppins', sans-serif;
        }

        .page {
            padding: 80px 30px;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                        url("../images/bg-birds.jpg") center/cover fixed;
            min-height: 100vh;
        }

        h1 {
            text-align: center;
            color: #ffd369;
            margin-bottom: 40px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
            gap: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .img-card {
            background: rgba(255,255,255,0.15);
            border-radius: 15px;
            overflow: hidden;
        }

        .img-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }
    </style>
</head>

<body>
<div class="page">

<h1><?= $birdNames[$type] ?> Gallery</h1>

<div class="gallery">
    <?php if ($images): foreach ($images as $img): ?>
        <div class="img-card">
            <img src="<?= $img ?>">
        </div>
    <?php endforeach; else: ?>
        <p style="color:white;text-align:center;">No images available.</p>
    <?php endif; ?>
</div>

</div>
</body>
</html>
