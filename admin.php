<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background-color: #2f3542;
      color: #fff;
      display: flex;
      flex-direction: column;
      padding: 20px 0;
      position: fixed;
      height: 100vh;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .sidebar a {
      padding: 15px 30px;
      color: #fff;
      text-decoration: none;
      display: block;
      transition: background 0.3s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #57606f;
    }

    /* Main content */
    .main-content {
      margin-left: 250px;
      padding: 40px;
      flex-grow: 1;
    }

    .main-content h1 {
      font-size: 2em;
      margin-bottom: 10px;
      color: #2f3542;
    }

    .main-content p {
      color: #57606f;
    }

    /* Dashboard cards */
    .dashboard-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }

    .card {
      background-color: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      cursor: pointer;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      margin-bottom: 10px;
      color: #2f3542;
    }

    .card p {
      color: #57606f;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 200px;
      }
      .main-content {
        margin-left: 200px;
        padding: 20px;
      }
    }

    @media (max-width: 600px) {
      body {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        flex-direction: row;
        overflow-x: auto;
        white-space: nowrap;
      }

      .sidebar a {
        display: inline-block;
        padding: 10px 20px;
      }

      .main-content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin.php" class="active">Dashboard</a>
    <a href="admin_pending_data.php">Pending Requests</a>
    <a href="approved_data.php">Approved Requests</a>
    <a href="admin_faculty.php">Faculty</a>
    <a href="course_ad.php">Courses</a>
    <a href="session_logout.php">Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h1>Welcome, Admin</h1>
    <p>Manage users, view statistics, and control the platform from here.</p>

    <div class="dashboard-cards">
      <div class="card" onclick="location.href='admin_pending_data.php'">
        <h3>Pending Requests</h3>
        <p>Review new registration requests.</p>
      </div>
      <div class="card" onclick="location.href='approved_data.php'">
        <h3>Approved Requests</h3>
        <p>View the list of approved users.</p>
      </div>
      <div class="card" onclick="location.href='admin_faculty.php'">
        <h3>Faculty</h3>
        <p>Manage faculty information and access.</p>
      </div>
      <div class="card" onclick="location.href='course_ad.php'">
        <h3>Courses</h3>
        <p>Add or edit course details.</p>
      </div>
      <div class="card" onclick="location.href='session_logout.php'">
        <h3>Logout</h3>
        <p>Sign out of the dashboard.</p>
      </div>
    </div>
  </div>

</body>
</html>
