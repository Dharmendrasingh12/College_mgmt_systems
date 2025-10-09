<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Graduate Courses</title>
  <style>
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
      color: #333;
      padding-top: 70px; 
    }

    
    .navbar {
      background-color: #111;
      position: fixed;
      top: 0;
      width: 100%;
      padding: 15px 0;
      text-align: center;
      z-index: 1000;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    .nav-links {
      list-style: none;
      display: flex;
      justify-content: center;
      gap: 30px;
    }
    .nav-links li a {
      color: #fff;
      text-decoration: none;
      font-size: 16px;
      padding: 8px 16px;
      border-radius: 8px;
      transition: background 0.3s ease;
    }
    .nav-links li a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    /* Main heading */
    h2.title {
      text-align: center;
      margin: 40px 0 20px;
      font-size: 28px;
      color: #007BFF;
    }

    /* Courses section */
    .courses-section {
      max-width: 1200px;
      margin: auto;
      padding: 20px;
    }
    .courses-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }

    .course-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }
    .course-card:hover {
      transform: translateY(-5px);
    }

    .course-card h3 {
      font-size: 16px;
      color: #007BFF;
      margin-bottom: 10px;
    }

    /* Responsive tweaks */
    @media (max-width: 600px) {
      .nav-links {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <ul class="nav-links">
      <li><a href="index.php">HOME</a></li>
      <!-- <li><a href="about.php">ABOUT</a></li> Uncomment if needed -->
    </ul>
  </nav>

  <!-- Page Content -->
  <h2 class="title">Graduate Courses</h2>
  <section class="courses-section">
    <div class="courses-grid">
      <div class="course-card">
        <h3>B.Tech (Computer Science & Engineering)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech (Hons.) CSE (AI and Analytics)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech CSE with Microsoft (AIML)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Electronics & Communication Engineering</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech EC with Minor in CS</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech EC with Specialization in VLSI</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Electrical & Electronics Engineering</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech (Electrical Engineering)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech EE with Minor in CS</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech EE (Electric Vehicle Tech)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Mechanical Engineering</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Mech with Minor in CS</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Mech (Automobile)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Mechatronics</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Civil Engineering</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Biotechnology</h3>
      </div>
      <div class="course-card">
        <h3>BCA / BCA (Hons./By Research)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Mech (Smart Manufacturing)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech EC (Lateral Entry)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Electronics & Computer Engineering</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech Mech (Lateral Entry)</h3>
      </div>
      <div class="course-card">
        <h3>BBA (Management Science)</h3>
      </div>
      <div class="course-card">
        <h3>BBA / BBA (Hons.)</h3>
      </div>
      <div class="course-card">
        <h3>B.Tech CSE (Lateral Entry)</h3>
      </div>
      <div class="course-card">
        <h3>BA Economics (Hons.)</h3>
      </div>
      <div class="course-card">
        <h3>BA English (Hons.)</h3>
      </div>
      <div class="course-card">
        <h3>BCA with Data Science</h3>
      </div>
      <div class="course-card">
        <h3>B.Sc. Physics (Hons.)</h3>
      </div>
      <div class="course-card">
        <h3>B.Sc. Mathematics (Data Science)</h3>
      </div>
      <div class="course-card">
        <h3>BA LLB (Hons.)</h3>
      </div>
      <div class="course-card">
        <h3>BBA LLB (Hons.)</h3>
      </div>
      <div class="course-card">
        <h3>B.Ed.</h3>
      </div>
      <div class="course-card">
        <h3>Pharm.D</h3>
      </div>
    </div>
  </section>

</body>
</html>
