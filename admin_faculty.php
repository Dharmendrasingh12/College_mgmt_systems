<?php
include "db.php";

$query = "SELECT name, designation, experience, department, status, phone, joining_date, teaching_field, salary, qualification, experience,
 address, dob, faculty_id FROM faculty";
$sql = mysqli_query($conn, $query);
// $row = mysqli_fetch_assoc($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty_data</title>
    <style>
        
    th, td {
    border-right: 2px solid black; /* Adds a vertical line between columns */
    padding: 12px;
    text-align: left;
    border-bottom: 2px solid black; 
    }
    .container{
        margin:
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
.deactivate {
    background-color: red;
}
.activate {
    background-color: green;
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
    <h2>Faculty Details</h2>
    <p>
        <!-- Total Approved Students: <?php echo $row1['total_approved']; ?> -->
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Experience</th>
                <th>DOB  </th>
                <th>Qualification</th>
                <th>TEACHING FIELD</th>
                <th>Department</th>
                <th>Contact no</th>
                <th>joining_date</th>
                <th>Salary</th>
                <th>Address</th>
                <th>Status</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($sql) > 0) {
                while ($row = mysqli_fetch_assoc($sql)) {
                    echo "<tr>
                        <td>" . $row['faculty_id'] . "</td>
                        <td>" . $row['name'] . "</td>
                        <td>" . $row['designation'] . "</td>
                        <td>" . $row['experience'] . "</td>
                        <td>" . $row['dob'] . "</td>
                        <td>" . $row['qualification'] . "</td>
                        <td>" . $row['teaching_field'] . "</td>
                        <td>" . $row['department'] . "</td>
                        <td>" . $row['phone'] . "</td>
                        <td>" . $row['joining_date'] . "</td>
                        <td>" . $row['salary'] . "</td>
                        <td>" . $row['address'] . "</td>
                        <td>" . $row['status'] . "</td>
                        <td>
                            <form method='POST' action='managed_faculty.php'>
                                <input type='hidden' name='faculty_id' value='{$row['faculty_id']}'>
                                <input type='hidden' name='status' value='{$row['status']}'>";
                                
                    if ($row['status'] == "Active") {
                        echo "<button type='submit' name='toggle_status' class='btn deactivate'>Deactivate</button>";
                    } else {
                        echo "<button type='submit' name='toggle_status' class='btn activate'>Activate</button>";
                    }

                    echo "</form>
                        </td>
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
