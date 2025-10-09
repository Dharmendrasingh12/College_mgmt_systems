<?php
include 'db.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $subject_id = $_POST['subject_id']; // Faculty selects subject
    $faculty_id = 1;  // Assuming faculty ID is available from session or login

    // Handle file upload
    $file_name = $_FILES['assignment_file']['name'];
    $file_tmp = $_FILES['assignment_file']['tmp_name'];
    $file_path = 'C:/Users/kanha/OneDrive/Desktop/new project' . $file_name;

    // Move uploaded file
    move_uploaded_file($file_tmp, $file_path);

    // Insert assignment into the database
    $sql = "INSERT INTO assignments (title, description, due_date, faculty_id, subject_id, file_path) 
            VALUES ('$title', '$description', '$due_date', '$faculty_id', '$subject_id', '$file_path')";

    if (mysqli_query($conn, $sql)) {
        echo "Assignment uploaded successfully!";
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
    <title>Upload Assignment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input[type="text"], input[type="date"], textarea, select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input[type="file"] {
            padding: 5px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 16px;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group select {
            font-size: 16px;
            color: #333;
        }

        .message {
            text-align: center;
            color: green;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upload Assignment</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Assignment Title</label>
                <input type="text" name="title" placeholder="Assignment Title" required>
            </div>

            <div class="form-group">
                <label for="description">Assignment Description</label>
                <textarea name="description" placeholder="Assignment Description" required></textarea>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="date" name="due_date" required>
            </div>

            <div class="form-group">
                <label for="subject_id">Select Subject</label>
                <select name="subject_id" required>
                    <?php
                    // Fetch available subjects for faculty
                    $result = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row['subject_id'] . "'>" . $row['subject_name'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="assignment_file">Assignment File</label>
                <input type="file" name="assignment_file" required>
            </div>

            <input type="submit" value="Upload Assignment">
        </form>
        <?php
        // Display success message after upload
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && mysqli_query($conn, $sql)) {
            echo "<div class='message'>Assignment uploaded successfully!</div>";
        }
        ?>
    </div>
</body>
</html>
