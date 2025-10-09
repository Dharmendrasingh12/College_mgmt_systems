<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location:faculty_login.php");
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];
$status = $_SESSION['status'];
$id = $_SESSION['faculty_id'];
$d = $_SESSION['designation'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Roboto', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #e0f7fa, #fff);
      color: #333;
    }

    .navbar {
      background-color: #00796b;
      padding: 15px 0;
    }

    .navbar ul {
      display: flex;
      justify-content: center;
      list-style: none;
    }

    .navbar li {
      margin: 0 20px;
    }

    .navbar a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
    }

    .navbar a:hover {
      color: #ffc107;
    }

    .dashboard-container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }

    .dashboard-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .dashboard-header h2 {
      color: #00796b;
      font-size: 28px;
    }

    .dashboard-header p {
      color: #555;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background-color: #e0f2f1;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      transition: 0.3s;
      cursor: pointer;
      box-shadow: 0px 5px 10px rgba(0,0,0,0.1);
    }

    .card:hover {
      transform: translateY(-5px);
      background-color: #b2dfdb;
    }

    .card h3 {
      margin-bottom: 10px;
      color: #00695c;
    }

    .footer {
      margin-top: 30px;
      text-align: center;
      color: #aaa;
    }
  </style>
</head>
<body>

  <div class="navbar">
    <ul>
      <li><a href="faculty.php">Dashboard</a></li>
      <li><a href="managed_student.php">Manage Students</a></li>
      <li><a href="announcement.php">Announcements</a></li>
      <li><a href="s.php">Logout</a></li>
    </ul>
  </div>

  <div class="dashboard-container">
    <div class="dashboard-header">
      <h2>Welcome, <?php echo $name; ?> 👋</h2>
      <p><?php echo "Designation: $d | ID: $id | Status: $status"; ?></p>
      <p>Email: <?php echo $email; ?></p>
    </div>

    <div class="card-grid">
      <div class="card" onclick="location.href='managed_student.php'">
        <h3>Manage Students</h3>
        <p>View and update student records.</p>
      </div>

      <div class="card" onclick="location.href='announcement.php'">
        <h3>Post Announcements</h3>
        <p>Share updates with your students.</p>
      </div>

      <div class="card" onclick="location.href='take_attendance.php'">
        <h3>Attendance</h3>
        <p>To Uplaod the Attendance!</p>
      </div>

      <div class="card" onclick="location.href='uplaod.php'">
        <h3>Assign New Assignment</h3>
        <p>Upload Assignment materials.</p>
      </div>
    </div>

    <div class="footer">
      &copy; <?php echo date('Y'); ?> Faculty Dashboard. All rights reserved.
    </div>
  </div>
</body>
</html>
