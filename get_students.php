<?php
session_start();
include 'db.php';

if (!isset($_SESSION['faculty_id'])) {
    die("Unauthorized access");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subject_id']) && isset($_POST['course_id'])) {
    $subject_id = $_POST['subject_id'];
    $course_id = $_POST['course_id'];
    
    // Get students enrolled in this course
    $query = "SELECT id as student_id, name 
              FROM logindata 
              WHERE course_id = '$course_id' 
              ORDER BY name";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        echo '<h5 class="mt-4">Students</h5>';
        echo '<table class="table table-bordered">';
        echo '<thead><tr><th>Name</th><th>Present</th><th>Absent</th></tr></thead>';
        echo '<tbody>';
        
        while ($student = mysqli_fetch_assoc($result)) {
            echo '<tr>';
            echo '<td>'.htmlspecialchars($student['name']).'</td>';
            echo '<td class="text-center"><input type="radio" name="attendance['.$student['student_id'].']" value="present" checked></td>';
            echo '<td class="text-center"><input type="radio" name="attendance['.$student['student_id'].']" value="absent"></td>';
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    } else {
        echo '<div class="alert alert-warning">No students enrolled in this course.</div>';
    }
}
?>