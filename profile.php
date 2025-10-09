<?php
session_start();
include "db.php";
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit();
}
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$status = $_SESSION['status'];
$id = intval($_SESSION['id']);
$query = "SELECT * FROM logindata WHERE id='$id'";
$sql = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }
        body {
            background: url('https://images.unsplash.com/photo-1596495577886-d920f1fb7238?fit=crop&w=1950&q=80') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }
        .navbar {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 15px;
            text-align: center;
        }
        .navbar ul {
            list-style-type: none;
            display: flex;
            justify-content: center;
        }
        .navbar li {
            margin: 0 20px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
        }
        .navbar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 20px;
        }
        .profile-card {
            max-width: 800px;
            margin: 100px auto;
            background: rgba(0, 0, 0, 0.6);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }
        .profile-card h2 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 30px;
            color: #f1c40f;
        }
        .profile-info {
            display: grid;
            grid-template-columns: 1fr 2fr;
            row-gap: 20px;
            column-gap: 10px;
        }
        .profile-info label {
            font-weight: bold;
            font-size: 18px;
            color: #ecf0f1;
        }
        .profile-info div {
            font-size: 18px;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <ul>
            <li><a href="student_dashboard.php">Back to Dashboard</a></li>
        </ul>
    </nav>

    <div class="profile-card">
        <h2>My Profile</h2>
        <?php
        if (mysqli_num_rows($sql) > 0) {
            while ($row = mysqli_fetch_assoc($sql)) {
                echo '<div class="profile-info">
                        <label>Roll No:</label> <div>' . $row['roll_number'] . '</div>
                        <label>Name:</label> <div>' . $row['name'] . '</div>
                        <label>Role:</label> <div>' . $row['role'] . '</div>
                        <label>Email:</label> <div>' . $row['email'] . '</div>
                        <label>Course:</label> <div>' . $row['course'] . '</div>
                        <label>Status:</label> <div>' . $row['status'] . '</div>
                    </div>';
            }
        } else {
            echo "<p style='text-align:center;'>No profile data found</p>";
        }
        ?>
    </div>

</body>
</html>
