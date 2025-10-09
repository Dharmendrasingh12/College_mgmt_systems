<?php
session_start();
include 'db.php';


if (!isset($_SESSION['faculty_id'])) {
    header("Location: login.php");
    exit();
}

$faculty_id = mysqli_real_escape_string($conn, $_SESSION['faculty_id']);

// Get courses and subjects the faculty teaches
$query = "SELECT c.course_id, c.course_name, s.subject_id, s.subject_name
          FROM faculty_subjects fs
          JOIN subjects s ON fs.subject_id = s.subject_id
          JOIN courses c ON s.course_id = c.course_id
          WHERE fs.faculty_id = '$faculty_id'
          ORDER BY c.course_name, s.subject_name";
$result = mysqli_query($conn, $query);

$courses = [];
$subjects_by_course = [];
$first_course_id = null;
$first_subject_id = null;

while ($row = mysqli_fetch_assoc($result)) {
    $course_id = $row['course_id'];
    $subject_id = $row['subject_id'];

    if (!isset($courses[$course_id])) {
        $courses[$course_id] = $row['course_name'];
        if ($first_course_id === null) $first_course_id = $course_id;
    }

    $subjects_by_course[$course_id][] = [
        'subject_id' => $subject_id,
        'subject_name' => $row['subject_name']
    ];

    if ($first_subject_id === null) $first_subject_id = $subject_id;
}

// Handle selected course and subject
$selected_course_id = $_POST['course_id'] ?? $first_course_id;
$selected_subject_id = $_POST['subject_id'] ?? (
    isset($subjects_by_course[$selected_course_id][0]['subject_id']) ? $subjects_by_course[$selected_course_id][0]['subject_id'] : null
);

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_attendance'])) {
    $date = $_POST['attendance_date'];
    $time = $_POST['attendance_time'];
    $datetime = mysqli_real_escape_string($conn, $date . ' ' . $time);
    $safe_subject_id = mysqli_real_escape_string($conn, $selected_subject_id);
    $safe_faculty_id = mysqli_real_escape_string($conn, $faculty_id);

    if (!empty($_POST['attendance'])) {
        foreach ($_POST['attendance'] as $student_id => $status) {
            $student_id = mysqli_real_escape_string($conn, $student_id);
            $status = $status === 'present' ? 'Present' : 'Absent';
            $status = mysqli_real_escape_string($conn, $status);

            $query = "INSERT INTO attendance (faculty_id, student_id, subject_id, status, date) 
                      VALUES ('$safe_faculty_id', '$student_id', '$safe_subject_id', '$status', '$datetime')";
            if (!mysqli_query($conn, $query)) {
                echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
            }
        }
        echo "<div class='alert alert-success'>Attendance recorded successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>No attendance data submitted.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-control:focus, .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
        }
    </style>
    
</head>
<body class="bg-light">
<body>
<header>
  <nav class="navbar" style="border-radius:30px; padding: 10px; background-color:white;">
    <ul style="list-style: none; margin: 0; padding: 0; display: flex;">
      <li style="margin: 0;">
        <a href="faculty.php" style="text-decoration: none; color: white; background-color: #0056b3; padding: 8px 16px; border-radius: 20px; display: inline-block;">
          BACK
        </a>
      </li>
    </ul>
  </nav>
</header>

    
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Take Attendance</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <!-- Date and Time -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="attendance_date" class="form-control" 
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Time</label>
                                    <input type="time" name="attendance_time" class="form-control" 
                                           value="<?= date('H:i') ?>" required>
                                </div>
                            </div>

                            <!-- Course Selection -->
                            <div class="mb-3">
                                <label class="form-label">Course</label>
                                <select name="course_id" class="form-select" required onchange="this.form.submit()">
                                    <?php foreach ($courses as $course_id => $course_name): ?>
                                        <option value="<?= $course_id ?>" <?= $selected_course_id == $course_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($course_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Subject Selection -->
                            <div class="mb-4">
                                <label class="form-label">Subject</label>
                                <select name="subject_id" class="form-select" required>
                                    <?php if (isset($subjects_by_course[$selected_course_id])): ?>
                                        <?php foreach ($subjects_by_course[$selected_course_id] as $subject): ?>
                                            <option value="<?= $subject['subject_id'] ?>" <?= $selected_subject_id == $subject['subject_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($subject['subject_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Student List -->
                            <?php if ($selected_subject_id): ?>
                                <h5 class="mb-3">Students</h5>
                                <?php
                                $student_query = "SELECT id AS student_id, name 
                                                  FROM logindata 
                                                  WHERE course_id = '$selected_course_id'
                                                  ORDER BY name";
                                $student_result = mysqli_query($conn, $student_query);
                                if (mysqli_num_rows($student_result) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Student Name</th>
                                                    <th class="text-center">Present</th>
                                                    <th class="text-center">Absent</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($student = mysqli_fetch_assoc($student_result)): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($student['name']) ?></td>
                                                        <td class="text-center">
                                                            <input type="radio" name="attendance[<?= $student['student_id'] ?>]" 
                                                                   value="present" checked class="form-check-input">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="radio" name="attendance[<?= $student['student_id'] ?>]" 
                                                                   value="absent" class="form-check-input">
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="d-grid mt-3">
                                        <button type="submit" name="submit_attendance" class="btn btn-primary btn-lg">
                                            Submit Attendance
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">No students found for this course.</div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
