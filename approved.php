<?php
include "db.php"; // Database connection include

if (isset($_POST['approve'])) {
    $user_id = $_POST['user_id']; // Form se `sr_no` milega

   
    $query = "SELECT * FROM pending_data WHERE sr_no = '$user_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $username = $row['sr_no']; // sr_no ko username banaya
        $email = $row['email'];
        $name = $row['first_name'];
        $password1 = $row['password']; 
        $course=$row['course'];
        $rollQuery = "SELECT MAX(CAST(SUBSTRING(roll_number, 4) AS UNSIGNED)) AS last_roll FROM logindata";
        $rollResult = mysqli_query($conn, $rollQuery);
        $rollRow = mysqli_fetch_assoc($rollResult);
        $nextRoll = ($rollRow['last_roll'] ?? 0) + 1; // Next roll number

        $roll_number = "GLA" . str_pad($nextRoll, 3, '0', STR_PAD_LEFT); 

       
        $insertQuery = "INSERT INTO logindata (id, name, role, email, password, roll_number,course) 
                        VALUES ('$username', '$name', 'student', '$email', '$password1', '$roll_number','$course')";

        if (mysqli_query($conn, $insertQuery)) {
            
            $updateQuery = "UPDATE pending_data SET status = 'Approved' WHERE sr_no = '$user_id'";
            mysqli_query($conn, $updateQuery);

            echo "<script>alert('User Approved & Added to LoginData!'); window.location.href='admin_pending_data.php';</script>";
        } else {
            echo "Error inserting into logindata: " . mysqli_error($conn);
        }
    } else {
        echo "User not found!";
    }
}
?>
