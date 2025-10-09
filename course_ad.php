<?php
include "db.php";

// Handle course deletion
if (isset($_POST['delete'])) {
    $id = $_POST['course_id'];
    mysqli_query($conn, "DELETE FROM courses WHERE course_id = '$id'");
    header("Location: course_ad.php");
}

// Handle course addition
if (isset($_POST['add'])) {
    $course_id = trim($_POST['course_id']);  // Accept custom course_id from user input
    $course_name = trim($_POST['course_name']);

    if (!empty($course_id) && !empty($course_name)) {
        // Ensure course_id is unique
        $check_query = "SELECT * FROM courses WHERE course_id = '$course_id'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            echo "<div class='alert alert-danger'>Course ID already exists!</div>";
        } else {
            // Insert new course
            mysqli_query($conn, "INSERT INTO courses (course_id, course_name) VALUES ('$course_id', '$course_name')");
            header("Location: course_ad.php");
        }
    }
}

$query = "SELECT * FROM courses";
$sql = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Course Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #eef2f3;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 90%;
      max-width: 1000px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 25px;
    }

    form {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
      gap: 10px;
    }

    input[type="text"] {
      padding: 10px;
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    .add-btn {
      background-color: #28a745;
      color: white;
    }

    .delete-btn {
      background-color: #dc3545;
      color: white;
      padding: 6px 12px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #ccc;
    }

    th {
      background-color: #007bff;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    tr:hover {
      background-color: #ddd;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Manage Courses</h2>

    <!-- Add Course Form -->
    <form method="POST">
      <input type="text" name="course_id" placeholder="Enter course ID" required />
      <input type="text" name="course_name" placeholder="Enter course name" required />
      <button type="submit" name="add" class="add-btn">Add Course</button>
    </form>

    <!-- Course Table -->
    <table>
      <tr>
        <th>Course ID</th>
        <th>Course Name</th>
        <th>Action</th>
      </tr>
      <?php
      if (mysqli_num_rows($sql) > 0) {
          while ($row = mysqli_fetch_assoc($sql)) {
              echo "<tr>
                  <td>{$row['course_id']}</td>
                  <td>{$row['course_name']}</td>
                  <td>
                      <form method='POST' style='display:inline;'>
                          <input type='hidden' name='course_id' value='{$row['course_id']}'>
                          <button type='submit' name='delete' class='delete-btn'>Delete</button>
                      </form>
                  </td>
              </tr>";
          }
      } else {
          echo "<tr><td colspan='3'>No courses found.</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
