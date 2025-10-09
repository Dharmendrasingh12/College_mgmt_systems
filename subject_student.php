<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit();
}

// Get course_id from session
if (!isset($_SESSION['course_id'])) {
    die("Error: course_id not set in session.");
}
$course_id=$_SESSION['course_id'];

// Fetch subjects for the student's course
$subject_query = "SELECT subject_id, subject_name FROM subjects WHERE course_id = '$course_id'";
$subject_result = mysqli_query($conn, $subject_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="student_dashboard.php">Back</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Your Subjects</h2>
        <table border="1">
            <tr>
                <th>Subject ID</th>
                <th>Subject Name</th>
            </tr>
            <?php
            if (mysqli_num_rows($subject_result) > 0) {
                while ($row = mysqli_fetch_assoc($subject_result)) {
                    echo "<tr>
                        <td>" . $row['subject_id'] . "</td>
                        <td>" . $row['subject_name'] . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No subjects found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
