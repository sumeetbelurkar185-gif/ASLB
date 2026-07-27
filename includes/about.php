<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Premium Bird Breeding & Sales</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
    margin: 0;
    background: #111;
}
.page-wrapper {
    padding: 60px 20px;
    background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                url("../assets/img/birds1 - Copy.jpg") center/cover no-repeat fixed;
    min-height: 100vh;
}


        .container {
            max-width: 1200px;
            margin: auto;
        }

        .page-title {
            text-align: center;
            color: #ffd369;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .page-subtitle {
            text-align: center;
            color: #eaeaea;
            max-width: 750px;
            margin: 0 auto 60px;
            font-size: 16px;
            line-height: 1.8;
        }

        .glass-section {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 45px;
            margin-bottom: 45px;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 40px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }

        .reverse {
            grid-template-columns: 1fr 1.3fr;
        }

        h2 {
            color: #ffd369;
            font-size: 28px;
            margin-bottom: 15px;
        }

        h2 i {
            margin-right: 10px;
        }

        p {
            color: #f1f1f1;
            line-height: 1.9;
            font-size: 15.5px;
            margin-bottom: 14px;
        }

        ul li {
            list-style: none;
            color: #fff;
            margin-bottom: 12px;
            font-size: 15px;
        }

        ul li i {
            color: #ffd369;
            margin-right: 10px;
        }

        .image-box {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .image-box img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 16px;
            border: 2px solid rgba(255,255,255,0.35);
            transition: 0.3s ease;
        }

        .image-box img:hover {
            transform: scale(1.07);
        }

        @media(max-width: 900px) {
            .glass-section,
            .reverse {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="container">
        ...

    <!-- PAGE HEADER -->
    <h1 class="page-title">About Our Bird Breeding Farm</h1>
    <p class="page-subtitle">
        Raising healthy, high-quality birds with care, transparency, and ethical
        breeding practices — trusted by bird lovers and breeders.
    </p>

    <!-- SECTION 1 -->
    <div class="glass-section">
        <div>
            <h2><i class="fa-solid fa-dove"></i> Who We Are</h2>
            <p>
                We are a dedicated bird breeding and management farm specializing in
                healthy, disease-free, and genetically balanced birds. Our mission
                is to combine traditional care with modern management systems.
            </p>
            <p>
                Every bird raised by us is monitored from egg laying to adulthood,
                ensuring the highest standards of quality and care.
            </p>
        </div>

        <div class="image-box">
            <img src="../assets/img/parot3">
            <img src="..\assets\img\lovebird">
        </div>
    </div>

    <!-- SECTION 2 -->
    <div class="glass-section reverse">
        <div class="image-box">
            <img src="..\assets\img\lovebreeding">
            <img src="..\assets\img\lovebreeding1">
        </div>

        <div>
            <h2><i class="fa-solid fa-seedling"></i> Ethical & Healthy Breeding</h2>
            <p>
                Our breeding practices prioritize bird health, comfort, and
                genetic quality. We follow structured breeding plans to avoid
                inbreeding and maintain strong bloodlines.
            </p>

            <ul>
                <li><i class="fa-solid fa-check-circle"></i> Controlled breeding cycles</li>
                <li><i class="fa-solid fa-heart-pulse"></i> Regular health monitoring</li>
                <li><i class="fa-solid fa-bowl-food"></i> Nutritionally balanced diet</li>
            </ul>
        </div>
    </div>

    <!-- SECTION 3 -->
    <div class="glass-section">
        <div>
            <h2><i class="fa-solid fa-laptop-code"></i> Smart Bird Management System</h2>
            <p>
                We use a digital Bird Management System to record breeding history,
                egg tracking, hatching success, bird sales, and health details.
            </p>
            <p>
                This technology ensures accuracy, transparency, and complete
                traceability for every bird we raise and sell.
            </p>
        </div>

        <div class="image-box">
            <img src="..\assets\img\smart">
            <img src="..\assets\img\feeding">
        </div>
    </div>

    <!-- SECTION 4 -->
    <div class="glass-section reverse">
        <div class="image-box">
            <img src="..\assets\img\healthy">
            <img src="..\assets\img\healthy1">
        </div>

        <div>
            <h2><i class="fa-solid fa-award"></i> Premium Quality & Sales Assurance</h2>
            <p>
                Every bird available for sale is carefully inspected and documented.
                Buyers receive birds with verified health status and breeding records.
            </p>

            <ul>
                <li><i class="fa-solid fa-shield-halved"></i> Guaranteed healthy birds</li>
                <li><i class="fa-solid fa-file-lines"></i> Complete documentation</li>
                <li><i class="fa-solid fa-handshake"></i> Trusted customer relationships</li>
            </ul>
        </div>
    </div>

    <!-- SECTION 5 -->
    <div class="glass-section">
        <div>
            <h2><i class="fa-solid fa-users"></i> Why Customers Trust Us</h2>
            <p>
                Our customers choose us because we focus on transparency,
                ethical practices, and long-term relationships.
            </p>

            <ul>
                <li><i class="fa-solid fa-star"></i> Experienced bird caretakers</li>
                <li><i class="fa-solid fa-chart-line"></i> High hatching success rates</li>
                <li><i class="fa-solid fa-comments"></i> Honest guidance and support</li>
            </ul>
        </div>

        <div class="image-box">
            <img src="..\assets\img\trust">
            <img src="..\assets\img\trust1">
        </div>
    </div>

</div>

</body>
</html>
