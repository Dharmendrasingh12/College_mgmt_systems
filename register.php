<?php
        session_start(); // ✅ Always at the top before any HTML
        // echo "<pre>";
        // print_r($_POST);
        // echo "</pre>";

        $message = " "; // Store the validation message
        if ($_SERVER["REQUEST_METHOD"] == "POST"){
            $name =$_POST['first_name']; 
            $fathername=$_POST['fathername'];
            $mothername=$_POST['mothername'];
            $dob=$_POST['dob'];
            $gender=$_POST['gender'];
            $mobile=$_POST['mobile'];
            $email=$_POST['email'];
            $address=$_POST['fulladdress'];
            $state=$_POST['state'];
            $city=$_POST['city'];
            $course=$_POST['course'];
            $quali=$_POST['quali'];
            $board=$_POST['board'];
            $passing=$_POST['passing'];
            $username=$_POST['username'];
            $password=$_POST['password'];
            // $password_hashed = password_hash($password, PASSWORD_BCRYPT);
            $marksheet=$_POST['marksheet'];
        }
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pass = $_POST['password'];
        $cpass = $_POST['cpassword'];

        if ($pass !== $cpass) {
            $_SESSION['message']= "❌ Conform Passwords do not match!";
        } else {
            $_SESSION['message'] = "✅ Conform Passwords match!";
        }header("location:register.php");
         unset($_SESSION['message']);
        
        }
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>REGISTER</title>
  <style>
    body {
        background-color: rgb(126, 136, 180);
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    .navbar {
        background-color: #333;
        padding: 10px;
        border-radius: 30px;
        text-align: center;
        margin-top:5px;
    }
    .navbar ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
    }
    .navbar li {
        margin: 0 15px;
    }
    .navbar a {
        color: white;
        text-decoration: none;
        font-size: 18px;
    }
    .navbar a:hover {
        background-color: #555;
        padding: 10px;
        border-radius: 5px;
    }
    .container {
        display: flex;
        justify-content: center;
        padding: 20px;
    }
    .left-column {
        margin-right: 50px;
        flex-basis: 30%;
    }
    .right-column {
        flex-basis: 50%;
    }
    .form {
        width: 100%;
        max-width: 600px;
        padding: 20px;
        border-radius: 10px;
        background-color: white;
    }
    .form input[type="text"], .form input[type="email"], .form input[type="tel"], .form input[type="date"],.form input[type="password"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    .form input[type="submit"], .form input[type="reset"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 10px 20px;
        margin-top: 10px;
        cursor: pointer;
        border-radius: 5px;
    }
    .form input[type="submit"]:hover, .form input[type="reset"]:hover {
        background-color: #45a049;
    }
    .form h3 {
        font-size: 22px;
        margin-bottom: 20px;
    }
    label {
        font-size: 16px;
        margin-bottom: 5px;
    }
    .contactdetail {
        margin-top: 20px;
    }#course ,#quali, #board, #passing{
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;

    }.marksheet {
    display: flex;
    align-items: center;
}
.file-input {
    margin: 0;
    padding: 0;
}
  </style>
</head>
<body>
<div class="nav">
   <header>
      <nav class="navbar">
         <ul>
            <li><a href="index.php">HOME</a></li>
            <li><a href="about.php">ABOUT</a></li>
         </ul>
      </nav>
   </header>
</div>

<div class="container">
    <div class="left-column">
        <h1>Welcome to Register Page</h1>
    </div>
    <div class="right-column">
        <form action="register.php" method="post" class="form">
            <label for="uname">First Name:</label>
            <input type="text" id="uname" name="first_name" placeholder="Enter your full name" required><br>

            <label for="fname">Father's Name:</label>
            <input type="text" name="fathername" id="fname" placeholder="Enter your father's name" required><br>

            <label for="mname">Mother's Name:</label>
            <input type="text" id="mname" name="mothername" placeholder="Enter your mother's name" required><br>

            <label for="dob">DOB:</label>
            <input type="date" id="dob" name="dob" required><br>

            <label for="male">Male:</label>
            <input type="radio" id="male" name="gender" value="male" required>
            <label for="female">Female:</label>
            <input type="radio" id="female" name="gender" value="female" required><br>
            <hr>
            <div class="contactdetail">
                <h3>Contact Details</h3>
                <label for="mobile">Mobile no:</label>
                <input type="tel" id="mobile" name="mobile" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" required><br>

                <label for="email">Email:</label>
                <input type="email" name="email" id="email" placeholder="Enter your Email" required><br>

                <label for="address">Full Address:</label>
                <input type="text" name="fulladdress" id="address" placeholder="Enter your full address" required><br>

                <label for="state">State:</label>
                <input type="text" name="state" id="state" placeholder="Enter your state name" required><br>

                <label for="city">City:</label>
                <input type="text" name="city" id="city" placeholder="Enter your city name" required><br>
            </div>
            <hr>
            <div class="academicdetail">
                <h3>Academic Details</H3>
                <label for="course">Course:</label>
                <select name="course" id="course">
                    <option value="" disabled selected>Select a Course</option>
                    <option value="BTECH">BTECH</option>
                    <option value="BCA">BCA</option>
                    <option value="BCOM">BCOM</option>
                </select><br>
                <label for="quali">Previous Qualification:</label>
                <select id="quali" name="quali">
                <option value="" disabled selected>Select Previous Qualification </option>
                    <option value="10TH">10TH</option>
                    <option value="12TH">12TH</option>
                    <option value="DIPLOMA">DIPLOMA</option>

                </select><br>
                <label for="board">Board:</label>
                <select name="board" id="board">
                <option value="" disabled selected>Select Board</option>
                    <option value="UP BOARD">UP BOARD</option>
                    <option value="CBSE BOARD">CBSE BOARD</option>
                    <option value="OTHER STATE BOARD">OTHER STATE BOARD</option>

                </select><br>
                <label for="passing">Year Of Passing:</label>
                <select name="passing" id="passing">
                <option value="" disabled selected>Select Passing Year</option>
                    <option value="2025">2025</option>
                    <option value="2024">2024</option>
                    <option value="2023">2023</option>
                    <option value="2022">2022</option>
                    <option value="2021">2021</option>
                    <option value="2020">2020</option>
                    <option value="2019">2019</option>

                </select>
                <label for="marksheet">Please submit previous Qualification Maeksheet: </label><br><br>
                <div><input type="file" name="marksheet" id="marksheet">
                <input type="button" value="Upload">
                
                


            </div>
            <hr>
            
            <div class="login">
                <h3>Login Credentials</h3>
                <label for="uname">User Name:</label>
                <input type="text" id="uname" name="username" placeholder="ENTER USERNAME">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="ENTER PASSWORD" required>
                <label for="cpassword">Conform Password:</label>
                <input type="password" id="cpassword" name="cpassword" placeholder="ENTER CONFORM PASSWORD" required>
            </div>
            <div>
            <?php
             // Assuming session_start() is already called at the top of the file, no need to call it again

             // Display the session message if available
             if (isset($_SESSION['message'])) {
                 echo $_SESSION['message']; // Display the session message
                 unset($_SESSION['message']); // Clear the session message after displaying it
             }
             ?>


            </div>
            <div class="button">
                <input type="submit" value="SUBMIT NOW">
                <input type="reset" value="RESET">
            </div>

        </form>
    </div>
</div>
<?php
$server="localhost";
$user="root";
$password1="";
$database="collegedata";
$conn=mysqli_connect($server,$user,$password1,$database);
if(!$conn){
    die("connection not established");
}
$result=false;
if ($conn && $_SERVER["REQUEST_METHOD"] == "POST"){

   
    $sql = "INSERT INTO `pending_data` 
            (`first_name`, `father_name`, `mother_name`, `dob`, `gender`, `mobile_no`, `email`, `full_address`, 
            `state`, `city`, `course`, `previous_qualification`, `board`, `year_of_passing`, `user_name`, `password`,`previous_passing_marksheet`) 
            VALUES 
            ('$name', '$fathername', '$mothername', '$dob', '$gender', '$mobile', '$email', '$address', 
            '$state', '$city', '$course', '$quali', '$board', '$passing', '$username', '$password','$marksheet')";

    $result=mysqli_query($conn,$sql);
}
if ($result) {
    $_SESSION['message'] = "✅ Your Registration is pending under Admin !";
    $_SESSION['form_submitted'] = true; // Set flag
    footer("Location: register.php"); // Redirect to prevent double submission
    unset($_SESSION['message']);
    exit();
}else {
    
    $_SESSION['message'] = "❌ Error: " . mysqli_error($conn);
    unset($_SESSION['message']);
    }



 ?>
<div>

</div>
</body>
</html>
