<?php
include "db.php";

if (isset($_POST['delete'])) {
    $course_id = $_POST['course_id']; // Correct variable name
    $delete_query = "DELETE FROM courses WHERE course_id = '$course_id'";

    if (mysqli_query($conn, $delete_query)) {
        header("Location: faculty.php"); // Redirect back
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
