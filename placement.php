
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placement Insights | GLA University</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        .navbar {
            background-color: #000;
            border-radius: 30px;
            text-align: center;
            position: fixed;
            top:0;
            left: 0;
            width: 100%;
            color: white;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }

        .hero-section {
            position: relative;
            width: 100%;
            /* height: 80vh; */
             overflow: hidden;
            margin-top: 20px;
        }

        .hero-section img {
            width: 100%;
            height: 100%;
           
        }

        .text-overlay {
            position: absolute;
            top: 20%;
            left: 20%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.6);
            padding: 20px 40px;
            color: white;
            font-size: 36px;
            font-weight: 600;
            border-radius: 12px;
            text-align: center;
        }

        .section {
            margin-top: 60px;
            padding: 40px 20px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            overflow: hidden;
        }

        .section img {
            width: 100%;
            border-radius: 12px;
        }

        .highlight-overlay {
            position: absolute;
            top: 85%;
            left: 90%;
            transform: translate(-50%, -50%);
            /* background: rgba(255,255,255,0.9); */
            color: #000;
            padding: 10px 30px;
            font-size: 28px;
            font-weight: bold;
            border: 2px solid #000;
            border-radius: 12px;
        }

        .container {
            margin-top: 40px;
        }

        /* Make the last image fully responsive */
        .achievers-section {
            position: relative;
            width: 70%;
            height: 60vh;
            
            
            
        }

        .achievers-section img {
            width:80%;
            height: 200%;
            /* object-fit: cover; Ensures the image maintains its aspect ratio */
        }

        /* Responsive Design for Mobile */
        @media (max-width: 768px) {
            .text-overlay {
                font-size: 28px;
                padding: 15px 30px;
            }

            .highlight-overlay {
                font-size: 22px;
                padding: 15px 25px;
            }
            
        }
        /* .full-screen-container {
            width: 100%;
            height: 100vh; /* 100% of the viewport height */
            background-color: #f0f0f0; /* Background color (you can change it) */
        } */
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <h4>Welcome to GLA University Placement Portal</h4>
    </div>

    <!-- Hero Section (Placement Insights) -->
    <div class="hero-section">
        <img src="https://www.gla.ac.in/images/placement-banner-n.jpg" alt="Placement Banner">
        <div class="text-overlay">PLACEMENT INSIGHTS<br>(PREVIOUS BATCH)</div>
    </div>

    <!-- Placement Data Section -->
    <div class="section">
        <h3 class="text-center">Placement Data</h3>
        <img src="https://www.gla.ac.in/images/placement-data.png" alt="Placement Data">
    </div>

    <!-- Achievers Section -->
    <div class="achievers-section">
        <img src="https://www.gla.ac.in/images/vm-stud6.png" alt="Top Achievers">
        <div class="highlight-overlay">
            Achievers<br>₹19.8 Lakhs Per Annum
        </div>
    </div>
    <div class="full-screen-container">
        <!-- You can add content here later -->
    </div>

</body>
</html>
