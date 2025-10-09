<?php
include "db.php"; // Ensure this file correctly connects to the database

if (isset($_POST['toggle_status'])) {
    $roll_number = $_POST['roll_number'];
    $current_status = $_POST['status'];
    $new_status = ($current_status == "Active") ? "Inactive" : "Active";
    // echo "$new_status <br> $roll_number <br> $current_status";
    $updated_query="UPDATE logindata SET status='$new_status' WHERE roll_number='$roll_number'";
    mysqli_query($conn,$updated_query);
    header("Location: managed_student.php"); // Redirect back
    exit();
    
    
   
}
?>
