<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "collegedata";

// Create connection
$conn = mysqli_connect($server, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch Data from Database
$sql = "SELECT * FROM logindata";
$result = mysqli_query($conn, $sql);

// Check if Query Execution is Successful
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            padding: 10px;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
            margin: auto;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: rgb(167, 110, 40);
            color: white;
            text-transform: uppercase;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            color: white;
        }
        .deactivate {
            background-color: red;
        }
        .activate {
            background-color: green;
        }
        .edit {
            background-color: grey;
            /* border: none; */
            padding: 5px 10px;
            cursor: pointer;
            color: white;

        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Roll Number</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Password</th>
                <th>Status</th>
                <th>Action</th>
                <th>Edit</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['roll_number']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['course']}</td>
                        <td>{$row['password']}</td>
                        <td>{$row['status']}</td>
                        <td>
                            <form method='POST' action='managed_data.php'>
                                <input type='hidden' name='roll_number' value='{$row['roll_number']}'>
                                <input type='hidden' name='status' value='{$row['status']}'>";
                                
                    if ($row['status'] == "Active") {
                        echo "<button type='submit' name='toggle_status' class='btn deactivate'>Deactivate</button>";
                    } else {
                        echo "<button type='submit' name='toggle_status' class='btn activate'>Activate</button>";
                    }

                    echo "</form>
                        </td>
                     <td>
                     <form method='POST' action='edit.php'>
                     <input type='hidden' name='roll_number' value='{$row['roll_number']}'>
                     <button type='edit' name='edit'class='edit' >Edit</button>
                     </form>
                     </td>

                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
