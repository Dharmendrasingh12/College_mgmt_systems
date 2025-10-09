
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute of Engineering & Technology</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fa;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            border-radius: 0 0 30px 30px;
        }
        .navbar a {
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 18px;
            margin: 0 10px;
            transition: background-color 0.3s ease;
        }
        .navbar a:hover {
            background-color: #007BFF;
            border-radius: 5px;
        }
        h2 {
            margin: 90px 30px 10px 30px;
            color: #333;
            font-size: 32px;
            font-weight: 600;
        }
        .content {
            margin: 80px 30px 30px 30px;
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }
        .content p {
            margin-bottom: 20px;
        }
        .image-container {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }
        .image-container img {
            width: 80%;
            border-radius: 10px;
        }
        .flex-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 40px;
        }
        .text-block {
            width: 40%;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin-right: 30px;
            font-size: 14px;
            color: #333;
        }
        .text-block p {
            text-align: justify;
        }
        .image-block {
            width: 50%;
        }
        .image-block img {
            width: 100%;
            border-radius: 8px;
        }
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header class="navbar">
    <a href="index.php">HOME</a>
    <a href="about.php">ABOUT</a>
</header>

<main>
    <h2>Institute of Engineering & Technology</h2>
    <div class="content">
        <p>The Institute of Engineering & Technology (IET) at GLA University is a hub of innovation, academic excellence, and technical expertise. Offering a wide range of undergraduate, postgraduate, and doctoral programs, IET fosters a culture of hands-on learning, industry-oriented research, and professional growth. With state-of-the-art infrastructure, experienced faculty, and strong industry partnerships, IET prepares students to excel in their respective fields and emerge as leaders in the engineering and technology sectors.</p>
        <div class="image-container">
            <img src="https://www.gla.ac.in/images/institute-overview.jpg" alt="Institute Overview">
        </div>
        <p>The Institute of Engineering and Technology (IET) at the university is a key leader because it was the program that started GLA University's journey toward academic excellence. Being the oldest among the existing institutes and one of the best Engineering Colleges in UP, the IET has proven and established its hallmark through quality education not only in the region and the state but much beyond.</p>
    </div>

    <div class="flex-container">
        <div class="text-block">
            <p>Under the umbrella of IET, the Department of Computer Engineering and Applications, Department of Electrical Engineering, Department of Electronics & Communications, Department of Mechanical Engineering, and Department of Civil Engineering offer their respective Undergraduate, Postgraduate, and Doctoral Programs.</p>
        </div>
        <div class="image-block">
            <img src="https://www.gla.ac.in/images/institute-overview-01.jpg" alt="Departments">
        </div>
    </div>
</main>

<footer class="footer">
    <p>&copy; 2025 GLA University. All rights reserved.</p>
</footer>

<script>
    // Hides the "About" tab in the navbar (you can keep it dynamic as per your requirement)
    let aboutTab = document.querySelector('.navbar a[href="about.php"]');
    if (aboutTab) {
        aboutTab.style.display = "none"; // "About" tab ko hide kar diya
    }
</script>

</body>
</html>
