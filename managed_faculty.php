<?php
include "db.php"; // Ensure this file correctly connects to the database

if (isset($_POST['toggle_status'])) {
    $faculty_id = $_POST['faculty_id'];
    $current_status = $_POST['status'];
    $new_status = ($current_status == "Active") ? "Inactive" : "Active";
    // echo "$new_status <br> $roll_number <br> $current_status";
    $updated_query="UPDATE faculty SET status='$new_status' WHERE faculty_id='$faculty_id'";
    mysqli_query($conn,$updated_query);
    header("Location: admin_faculty.php"); // Redirect back
    exit();
    
    
   
}
?>