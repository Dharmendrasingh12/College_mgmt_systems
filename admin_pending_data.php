<?php
include "db.php";

$sql = "SELECT * FROM pending_data WHERE status = 'pending' ORDER BY sr_no DESC";
$result = mysqli_query($conn, $sql);
$sql1 = "SELECT COUNT(*) AS total_pending FROM pending_data WHERE status = 'pending'";
$result1 = mysqli_query($conn, $sql1);
$row1 = mysqli_fetch_assoc($result1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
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
        .container {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            color: white;
            background: rgb(34, 244, 255);
            padding: 8px 8px;
            border-radius: 8px;
            text-align: center;
            width: fit-content;
            margin: 20px auto;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }
        .navbar {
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
            border-radius: 5px;
        }
        .f {
            color: #4CAF50;
            border: none;
            padding: 10px 10px;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 10px;
        }
        .custom-button:hover {
            background-color: #218838;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<header>
    <nav class="navbar" style="border-radius:30px;">
        <ul>
            <li><a href="admin.php">BACK</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <div class="total">
        <?php echo "Total pending student registrations: " . $row1['total_pending']; ?>
    </div>
    <h2>Pending Student Registrations</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Father Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>" . $row['first_name'] . "</td>
                        <td>" . $row['father_name'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['course'] . "</td>
                        <td>" . $row['status'] . "</td>
                        <td class='f'>  
                            <form method='POST' action='approved.php'>
                                <input type='hidden' name='user_id' value='" . $row['sr_no'] . "'>
                                <input type='submit' name='approve' value='Approve' " . ($row['status'] == 'approved' ? 'disabled' : '') . ">
                            </form>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center;'>No pending data found</td></tr>";
            }

            mysqli_close($conn);
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
