<?php
include "db.php";
$loginMessage = "";
$loginClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['id'];
    $password = $_POST['password'];

    $sql = "SELECT faculty_id, password, designation, email, name, status FROM faculty WHERE faculty_id = '$user'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $stored_password = $row['password'];
        $status = $row['status'];
        $email = $row['email'];
        $name = $row['name'];
        $id = $row['faculty_id'];
        $d = $row['designation'];

        if ($status !== 'Active') {
            $loginMessage = "Your account is under admin review.";
            $loginClass = "warning";
        } elseif ($password == $stored_password) {
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['faculty_id'] = $id;
            $_SESSION['status'] = $status;
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $name;
            $_SESSION['designation'] = $d;

            header("location: faculty.php");
            exit();
        } else {
            $loginMessage = "Invalid Password! Try again.";
            $loginClass = "error";
        }
    } else {
        $loginMessage = "Invalid User ID! Try again.";
        $loginClass = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Login</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #2c3e50, #3498db);
      color: #333;
    }

    .container {
      max-width: 800px;
      margin: 50px auto;
      display: flex;
      background-color: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .left-column {
      flex: 1;
      background: #2980b9;
      color: #fff;
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .right-column {
      flex: 1;
      padding: 40px;
    }

    h3 {
      text-align: center;
      color: #444;
    }

    label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }

    .button {
      margin-top: 20px;
      text-align: center;
    }

    .button input {
      padding: 10px 20px;
      margin: 5px;
      border: none;
      background-color: #3498db;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    .button input[type="reset"] {
      background-color: #e74c3c;
    }

    .button input:hover {
      opacity: 0.85;
    }

    .message-box {
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
      text-align: center;
      font-weight: bold;
    }

    .error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .warning {
      background-color: #fff3cd;
      color: #856404;
      border: 1px solid #ffeeba;
    }
  </style>
</head>
<body>
  <!-- <?php require 'navbar.php'; ?> -->

  <div class="container">
    <div class="left-column">
      <div>Welcome Faculty! <br> Login Here</div>
    </div>

    <div class="right-column">
      <?php if ($loginMessage != ""): ?>
        <div class="message-box <?php echo $loginClass; ?>">
          <?php echo $loginMessage; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="faculty_login.php" class="form">
        <h3>Faculty Login Portal</h3>
        <label for="fid">Faculty ID:</label>
        <input type="text" id="fid" name="id" placeholder="Enter your ID" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <div class="button">
          <input type="submit" value="Login">
          <input type="reset" value="Reset">
        </div>
      </form>
    </div>
  </div>
</body>
</html>
