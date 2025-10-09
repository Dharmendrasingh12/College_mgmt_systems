<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];
$status = $_SESSION['status'];
$id = $_SESSION['id'];
$course_id = $_SESSION['course_id'];

$announcement_query = "SELECT a.message, a.created_at, f.name AS faculty_name 
                       FROM announcements a 
                       JOIN faculty f ON a.faculty_id = f.faculty_id 
                       ORDER BY a.created_at DESC 
                       LIMIT 5";
$announcement_result = mysqli_query($conn, $announcement_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
    }

    body {
      display: flex;
      background: #f2f5f9;
      min-height: 100vh;
    }

    .sidebar {
      width: 250px;
      background: #1e1e2f;
      color: white;
      padding: 30px 20px;
      position: fixed;
      height: 100vh;
    }

    .sidebar h2 {
      margin-bottom: 30px;
      font-size: 22px;
      color: #ffcc00;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 12px 0;
      font-size: 16px;
      margin: 8px 0;
    }

    .sidebar a:hover {
      background: #2e2e40;
      border-radius: 6px;
      padding-left: 10px;
    }

    .main-content {
      margin-left: 250px;
      padding: 40px;
      flex-grow: 1;
    }

    .card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 25px;
      margin-bottom: 30px;
    }

    .card h3 {
      margin-bottom: 20px;
      color: #333;
    }

    .profile-info p, .announcement-item p {
      font-size: 16px;
      margin: 6px 0;
    }

    .announcement-item {
      background: #f4f6fa;
      border-left: 4px solid #007bff;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
    }

    .status {
      font-weight: bold;
      color: green;
    }

    @media screen and (max-width: 768px) {
      .sidebar {
        display: none;
      }

      .main-content {
        margin-left: 0;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2><i class="fas fa-user-graduate"></i> Student Panel</h2>
    <a href="student_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="profile.php"><i class="fas fa-id-badge"></i> Profile</a>
    <a href="subject_student.php"><i class="fas fa-book"></i> Subjects</a>
    <a href="assignment.php"><i class="fas fa-book"></i> Assignment</a>
    <a href="session_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <div class="main-content">
    <div class="card">
      <h3><i class="fas fa-user-circle"></i> Welcome, <?php echo $name; ?>!</h3>
      <div class="profile-info">
        <p><strong>Student ID:</strong> <?php echo $id; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Status:</strong> <span class="status"><?php echo $status; ?></span></p>
      </div>
    </div>

    <div class="card">
      <h3><i class="fas fa-bullhorn"></i> Latest Announcements</h3>
      <?php while ($row_announcement = mysqli_fetch_assoc($announcement_result)) { ?>
        <div class="announcement-item">
          <p><?php echo $row_announcement['message']; ?></p>
          <p><strong>By:</strong> <?php echo $row_announcement['faculty_name']; ?></p>
          <span class="date"><?php echo date("d M Y, h:i A", strtotime($row_announcement['created_at'])); ?></span>
        </div>
      <?php } ?>
    </div>
  </div>
  
</body>
</html>
