<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our University</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
        }

        /* Navigation Bar */
        .navbar {
            display: flex;
            justify-content: space-between;
            background-color: #333;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 50px;
            width: 97%;
        }

        .navbar ul {
            display: flex;
            list-style: none;
            padding: 0;
        }

        .navbar li {
            margin: 0 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .navbar a:hover {
            color: #ff6347;
        }

        /* Hero Section */
        .hero {
            position: relative;
            width: 100%;
            height: 500px;
            background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?fm=jpg&q=60&w=3000');
            background-position: center;
            background-size: cover;
            text-align: center;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero h1 {
            font-size: 50px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
        }

        .hero p {
            font-size: 18px;
            margin-top: 20px;
        }

        .hero .btn {
            background-color: #ff6347;
            color: white;
            font-size: 18px;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        .hero .btn:hover {
            background-color: #e5532e;
        }

        /* Course Section */
        .course-section {
            background-color: #f9f9f9;
            padding: 40px 0;
            text-align: center;
        }

        .course-section h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .course-section .course-card {
            display: inline-block;
            background-color: white;
            margin: 15px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 200px;
            text-align: center;
            transition: box-shadow 0.3s ease;
        }

        .course-section .course-card:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .course-section .course-card h3 {
            margin: 10px 0;
        }

        .course-section .course-card p {
            font-size: 14px;
            color: #555;
        }

        .course-section .course-card .btn {
            background-color: #ff6347;
            color: white;
            padding: 8px 15px;
            font-size: 14px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        /* Image Gallery Section */
        .image-gallery {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 40px 0;
        }

        .image-gallery img {
            width: 30%;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Testimonials Section */
        .testimonial-section {
            background-color: #e6f7ff;
            padding: 40px 0;
            text-align: center;
        }

        .testimonial-section h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .testimonial {
            font-style: italic;
            font-size: 18px;
            margin: 20px;
            color: #333;
        }

        /* News Section */
        .news-section {
            padding: 40px 0;
            text-align: center;
        }

        .news-section h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .news-card {
            background-color: white;
            margin: 15px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 250px;
            display: inline-block;
            transition: box-shadow 0.3s ease;
        }

        .news-card:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .news-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .news-card p {
            font-size: 14px;
            color: #555;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        footer p {
            margin: 0;
        }

        /* Social Media Icons */
        .social-icons {
            margin-top: 10px;
        }

        .social-icons a {
            margin: 0 10px;
            color: white;
            font-size: 20px;
            text-decoration: none;
        }

        .social-icons a:hover {
            color: #ff6347;
        }

    </style>
</head>
<body>

    <header>
        <nav class="navbar">
            <ul>
                <li><a href="about.php">ABOUT US</a></li>
                <li><a href="academics.php">ACADEMICS</a></li>
                <li><a href="course.php">COURSES</a></li>
                <li><a href="placement.php">PLACEMENTS</a></li>
                <li><a href="login.php">LOG IN</a></li>
                <li><a href="register.php">REGISTER</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <div class="hero">
        <div>
            <h1>Welcome to Our University</h1>
            <p>Excellence in Education, Innovation, and Research</p>
            <a href="about.php" class="btn">Learn More</a>
        </div>
    </div>

    <hr style="border: 1px solid #ddd; margin: 40px 0;">

    <!-- Courses Section -->
    <div class="course-section">
        <h2>Explore Our Courses</h2>
        <div class="course-card">
            <h3>Computer Science</h3>
            <p>Learn the fundamentals of computing and programming.</p>
            <a href="course.php" class="btn">Learn More</a>
        </div>
        <div class="course-card">
            <h3>Business Administration</h3>
            <p>Gain a strong foundation in business principles.</p>
            <a href="course.php" class="btn">Learn More</a>
        </div>
    </div>

    <!-- Image Gallery Section -->
    <div class="image-gallery">
        <img src="https://media.istockphoto.com/id/2160874359/photo/university-of-michigan-campus-fall.webp?a=1&b=1&s=612x612&w=0&k=20&c=JqQTG1aNO7MZOkAhoFEM8ry7JyvSDFZUWC3xXazTCT4=" alt="Campus Image 1">
        <img src="https://media.istockphoto.com/id/1779070756/photo/two-university-students-walk-down-campus-stairs.webp?a=1&b=1&s=612x612&w=0&k=20&c=6M6XJocLF9P8p2jlAUwZhGGMiosxZcgELucrn7avHNE=" alt="Campus Image 2">
        <img src="https://images.unsplash.com/photo-1577985043696-8bd54d9f093f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2FtcHVzfGVufDB8fDB8fHww" alt="Campus Image 3">
    </div>

    <!-- Testimonials Section -->
    <div class="testimonial-section">
        <h2>What Our Students Say</h2>
        <div class="testimonial">
            "The university provides a great learning experience with top-notch professors and excellent facilities!"
        </div>
        <div class="testimonial">
            "I am proud to be a part of this university. The environment is amazing, and the courses are very well-structured."
        </div>
    </div>

    <!-- News Section -->
    <div class="news-section">
        <h2>Latest News</h2>
        <div class="news-card">
            <h3>New Research Initiative Launched</h3>
            <p>Our university has launched a new research initiative to focus on sustainable development.</p>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Our University. All rights reserved.</p>
        <div class="social-icons">
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">LinkedIn</a>
        </div>
    </footer>

</body>
</html>
