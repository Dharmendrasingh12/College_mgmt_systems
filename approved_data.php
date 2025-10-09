<?php
include 'db.php';
// include 'navbar.php';

$query = "SELECT * FROM pending_data WHERE status = 'approved'";
$result = mysqli_query($conn, $query);
$sql1 = "SELECT COUNT(*) AS total_approved FROM pending_data WHERE status = 'approved'";
$result1 = mysqli_query($conn, $sql1);
$row1 = mysqli_fetch_assoc($result1);
// while($row=mysqli_fetch_assoc($result)){
//     echo "Email: " .$row['email'];
//     echo"&nbsp";    echo"&nbsp";
//     echo"&nbsp";

//     echo " sr_no: " . $row['sr_no'] ;
//     echo"&nbsp";
//     echo"&nbsp";
//     echo"&nbsp";
//     echo " Name: ".$row['first_name'];    echo"&nbsp";
//     echo"&nbsp";
//     echo"&nbsp";
//     echo "Father name: ".$row['father_name'];
//     echo"&nbsp";
//     echo"&nbsp";
//     echo"&nbsp";
//     echo "password: ".$row['password'];


// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Students</title>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let homeLink = document.querySelector('.navbar a[href="index.php"]');
            if (homeLink) {
                homeLink.innerText = "BACK";  // "Home" ka text "BACK" kar diya
                homeLink.href = "pending.php";  // "index.php" ka link "pending.php" kar diya
            }

            let aboutTab = document.querySelector('.navbar a[href="#"]');
            if (aboutTab) {
                aboutTab.style.display = "none"; // "About" tab ko hide kar diya
            }
        });
    </script>

    <!-- <link rel="stylesheet" href="approved.css"> -->
<style>
    th, td {
    border-right: 2px solid black; /* Adds a vertical line between columns */
    padding: 12px;
    text-align: left;
    border-bottom: 2px solid black; 
    }
    .container{
        margin
    }
    /* Table Container */
.container {
    width: 90%;
    margin: 20px auto;
    overflow-x: auto; /* Prevents horizontal scroll */
    background-color: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}

/* Table Styling */
.container table {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

/* Table Header */
.container th {
    background-color: rgb(167, 110, 40);
    color: white;
    text-transform: uppercase;
    padding: 12px;
    border-bottom: 2px solid #ddd;
}

/* Table Cells */
.container td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

/* Hover Effect */
.container tr:hover {
    background-color: #f1f1f1;
}.navbar {
    background-color: #333;
    padding: 10px;
    border-radius: 30px;
    text-align: center;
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
     border-radius: 15px;
}




</style>
</head>
<body>
    <div>
        <nav class="navbar">
            <ul>
                <li><a href="admin.php">BACK</a></li>
            </ul>
        </nav>
    </div>

<div class="container">
    <h2>Approved Student Registrations</h2>
    <p>
        Total Approved Students: <?php echo $row1['total_approved']; ?>
    </p>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Father Name</th>
                <th>Course</th>
                <th>Passing Year</th>
                <th>Qualification</th>
                <th>Board</th>
                <th>Email</th>
                <th>State</th>
                <th>Address</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>" . $row['first_name'] . "</td>
                        <td>" . $row['father_name'] . "</td>
                        <td>" . $row['course'] . "</td>
                        <td>" . $row['year_of_passing'] . "</td>
                        <td>" . $row['previous_qualification'] . "</td>
                        <td>" . $row['board'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['state'] . "</td>
                        <td>" . $row['full_address'] . "</td>
                        <td>" . $row['password'] . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='9' style='text-align: center;'>No approved data found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
