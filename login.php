<?php
include "db.php";
$loginMessage = "";
$loginClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['id'];
    $password = $_POST['password'];

    $sql = "SELECT id, password, email, course_id, name, status FROM logindata WHERE id = '$user'";
    $result = mysqli_query($conn, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
        if ($row['status'] !== 'Active') {
            $loginMessage = "Your account is under admin review.";
            $loginClass = "warning";
        } else if ($password == $row['password']) {
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $row['id'];
            $_SESSION['status'] = $row['status'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['course_id'] = $row['course_id'];

            header("location: student_dashboard.php");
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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Login</title>
  <style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: url('https://images.unsplash.com/photo-1601582584553-00f63e4a74a7?fit=crop&w=1950&q=80') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        max-width: 400px;
        width: 100%;
        text-align: center;
    }

    .login-card h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .login-card input[type="number"],
    .login-card input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
    }

    .login-card input[type="submit"],
    .login-card input[type="reset"] {
        width: 48%;
        padding: 12px;
        margin-top: 20px;
        border: none;
        background-color: #007BFF;
        color: white;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    .login-card input[type="reset"] {
        background-color: #6c757d;
    }

    .login-card input[type="submit"]:hover,
    .login-card input[type="reset"]:hover {
        opacity: 0.9;
    }

    .message-box {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 6px;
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
  <form method="POST" action="login.php" class="login-card">
    <h2>Student Login</h2>
    <?php if (!empty($loginMessage)) : ?>
      <div class="message-box <?php echo $loginClass; ?>">
        <?php echo $loginMessage; ?>
      </div>
    <?php endif; ?>
    <input type="number" name="id" placeholder="Enter your ID" required>
    <input type="password" name="password" placeholder="Enter your Password" required>
    <input type="submit" value="Login">
    <input type="reset" value="Reset">
  </form>
</body>
</html>
