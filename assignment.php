<?php
include 'db.php';

$student_id = 1; // Get student ID from session or database as appropriate
$sql = "SELECT * FROM assignments";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Assignments</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f3f4f6;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 900px;
      margin: auto;
    }
    .title {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }
    .assignment-card {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 25px;
      margin-bottom: 25px;
    }
    .assignment-card h3 {
      margin: 0 0 10px;
      color: #333;
    }
    .assignment-card p {
      margin: 5px 0;
      color: #555;
    }
    .assignment-card small {
      color: #999;
    }
    .assignment-card form {
      margin-top: 15px;
    }
    input[type="submit"] {
      margin-top: 10px;
      padding: 8px 16px;
      background-color: #4CAF50;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    input[type="submit"]:hover {
      background-color: #388e3c;
    }
    .uploaded {
      color: green;
      font-weight: bold;
      margin-top: 10px;
    }
    .expired {
      color: red;
      font-weight: bold;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="title">📚 Your Assignments</h2>

    <?php while ($row = mysqli_fetch_assoc($result)) {
        $assignment_id = $row['id'];
        $due_date = $row['due_date'];
        $current_date = date('Y-m-d'); // Current date in Y-m-d format

        // Check if the assignment is already submitted
        $check_submission = mysqli_query($conn, "SELECT * FROM submissions WHERE student_id = $student_id AND assignment_id = $assignment_id");
        $uploaded = mysqli_num_rows($check_submission) > 0;

        // Check if the assignment's due date has passed
        $due_date_timestamp = strtotime($due_date);
        $current_date_timestamp = strtotime($current_date);
        $due_date_expired = $current_date_timestamp > $due_date_timestamp;
    ?>
      <div class="assignment-card">
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <small>Due Date: <?php echo $row['due_date']; ?></small>

        <?php if ($uploaded): ?>
          <p class="uploaded">✅ Already Submitted</p>
        <?php elseif ($due_date_expired): ?>
          <p class="expired">❌ Due Date Passed. You can no longer submit this assignment.</p>
        <?php else: ?>
          <form action="upload_submission.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="assignment_id" value="<?php echo $assignment_id; ?>">
            <input type="file" name="student_file" required><br>
            <input type="submit" value="Submit Assignment">
          </form>
        <?php endif; ?>
      </div>
    <?php } ?>
  </div>
</body>
</html>
