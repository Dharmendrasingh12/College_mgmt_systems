<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $faculty_id = $_SESSION['faculty_id']; // Assume faculty is logged in
    $message = $_POST['message'];

    $sql = "INSERT INTO announcements (faculty_id, message) VALUES ('$faculty_id', '$message')";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Announcement added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Announcement</title>
    
    <link rel="stylesheet" href="announce.css">

</head>
<div class="navbar">
    <a href="faculty.php" class="back-btn">⬅ Back</a>
</div>
<body>

<div class="container">
    <h2>Post an Announcement</h2>
    <form method="POST">
        <textarea name="message" required placeholder="Enter announcement"></textarea><br><br>
        <button type="submit">Post Announcement</button>
    </form>
</div>

</body>
</html>
