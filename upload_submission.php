<?php
include 'db.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $assignment_id = $_POST['assignment_id'];
    $student_id = 2326; // Get from session or login
    $file_name = $_FILES['student_file']['name'];
    $file_tmp = $_FILES['student_file']['tmp_name'];
    $file_path = 'C:/Users/kanha/OneDrive/Desktop/new project' . $file_name;

    // Move the uploaded file
    move_uploaded_file($file_tmp, $file_path);

    // Insert submission into the database
    $sql = "INSERT INTO submissions (assignment_id, student_id, file_path, submitted_at) 
            VALUES ('$assignment_id', '$student_id', '$file_path', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "Assignment submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Assignment</title>
</head>
<body>
    <h2>Submit Assignment</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="assignment_id" value="1"> <!-- Assignment ID -->
        <input type="file" name="student_file" required><br>
        <input type="submit" value="Submit Assignment">
    </form>
</body>
</html>
