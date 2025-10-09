<?php
include 'db.php';
include "navbar.php";
$message="";

if (isset($_POST['roll_number'])) {  
    $roll_number = $_POST['roll_number'];
    // echo "$roll_number";
}

if(isset($_POST['submit'])){
    $new_name = $_POST['name'];
    $new_email = $_POST['email'];
    $new_course = $_POST['course'];
    $roll_number = $_POST['rollno']; 

    $query = "UPDATE `logindata` SET 
              `name` = '$new_name',
              `email` = '$new_email',
              `course` = '$new_course' 
              WHERE `roll_number` = '$roll_number'";

    $sql = mysqli_query($conn, $query);

    if($sql){
        $message = "Updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn); 
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="edit.css">
    <script>
        let aboutTab = document.querySelector('.navbar a[href="about.php"]');
            if (aboutTab) {
                aboutTab.style.display = "none"; // "About" tab ko hide kar diya
            }
    document.addEventListener("DOMContentLoaded", function() {
    let homeLink = document.querySelector('li a[href="index.php"]');
    if (homeLink) {
        homeLink.textContent = "BACK";
        homeLink.href = "managed_student.php";
    }
});

    </script>
    <style>
        .navbar{
           margin-top:20px;
           text-align:center;
           justify-content:center;

        }
        .navbar li a{
            margin-left:15px;
        }

        

    </style>
</head>

<body>

   <h2>Edit Student details</h2>
   <?php if(!empty($message)): ?>
       <p style="color: green; font-weight: bold;"><?php echo $message; ?></p>
   <?php endif; ?>
   <form action="edit.php" class="form-container"method="POST">
    <input type="hidden" name="rollno" value="<?php echo $roll_number; ?>">

   <label>Name:</label>
   <input type="text" name="name" placeholder="Enter your Name " required><br><br>
    <label>Email:</label>
    <input type="text" name="email" placeholder="Enter your Email"  required><br><br>
    <label>Course:</label>
    <input type="text" name="course" placeholder="Enter your Course "  required><br><br>
        <button type="submit" name="submit" value="submit">Submit</button> 
        <button type="reset" name="reset" value="reset" id="rst" >Reset</button> 
   
   </form>
</body>
</html>

