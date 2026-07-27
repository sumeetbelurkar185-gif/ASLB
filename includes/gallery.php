<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bird Gallery | ASL Birds</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            background: #000;
            font-family: 'Poppins', sans-serif;
        }

        .page {
            padding: 90px 30px;
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                        /* url("../assets/img/gallery.jpg") center/cover fixed; */
            min-height: 100vh;
        }

        h1 {
            text-align: center;
            color: #ffd369;
            margin-bottom: 50px;
            letter-spacing: 1px;
        }

        /* ===============================
           GALLERY GRID
        ================================ */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .gallery-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0,0,0,0.6);
        }

        .gallery-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        /* Hover Zoom */
        .gallery-card:hover img {
            transform: scale(1.12);
        }

        /* Overlay */
        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: 0.4s;
        }

        .gallery-card:hover .overlay {
            opacity: 1;
        }

        .overlay h3 {
            color: #ffd369;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

<div class="page">
    <h1>Bird Gallery</h1>

   <div class="gallery-grid">

    <div class="gallery-card">
        <img src="../assets/img/birds1.jpg" alt="Bird">
        <div class="overlay"></div>
    </div>

    <div class="gallery-card">
        <img src="../assets/img/budgeirar.jpg" alt="Bird">
        <div class="overlay"></div>
    </div>

    <div class="gallery-card">
        <img src="../assets/img/cockatail.jpg" alt="Bird">
        <div class="overlay"></div>
    </div>

    <div class="gallery-card">
        <img src="../assets/img/family.jpg" alt="Bird">
        <div class="overlay"></div>
    </div>

    <div class="gallery-card">
        <img src="../assets/img/family1.jpg" alt="Bird">
        <div class="overlay"></div>
    </div>




<div class="gallery-card">
            <img src="../assets/img/family3.jpg" alt="Bird">
            <div class="overlay"></div>
                
            </div>
        

        <div class="gallery-card">
            <img src="../assets/img/family6.jpg" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>

        <div class="gallery-card">
            <img src="../assets/img/finch.jpg" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>

        <div class="gallery-card">
            <img src="../assets/img/healthy" alt="Bird">
            <div class="overlay"></div>
                
         
        </div>

        <div class="gallery-card">
            <img src="../assets/img/healthy1" alt="Bird">
            <div class="overlay"></div>
                
        
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image2" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
        
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image4" alt="Bird">
            <div class="overlay"></div>
                
         
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image5" alt="Bird">
            <div class="overlay"></div>
                
          
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image6" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image7" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image8" alt="Bird">
            <div class="overlay"></div>
                
          
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image9" alt="Bird">
            <div class="overlay"></div>
                
         
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image10" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>

        
        <div class="gallery-card">
            <img src="../assets/img/lovebird" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
        <div class="gallery-card">
            <img src="../assets/img/parot3" alt="Bird">
            <div class="overlay"></div>
                
         
        </div>

        <div class="gallery-card">
            <img src="../assets/img/parot4" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/parrot" alt="Bird">
            <div class="overlay"></div>
                
          
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image2" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image8" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image6" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image5" alt="Bird">
            <div class="overlay"></div>
                
           
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image9" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image10" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>

        <div class="gallery-card">
            <img src="../assets/img/image6" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/parot3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>
         <div class="gallery-card">
            <img src="../assets/img/image3" alt="Bird">
            <div class="overlay"></div>
                
            
        </div>   
        </div>    
    </div>
</div>

</body>
</html>
