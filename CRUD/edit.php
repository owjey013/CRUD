<?php
require_once 'classes/student.php';
require_once 'classes/attendance.php';

$studentManager = new Student();
$attendanceManager = new Attendance();

$type = $_GET['type'] ?? null;
$singleRecord = null;

if ($type === "student") {
    $id = $_GET['student_id'] ?? null;
    $singleRecord = $studentManager->getStudentById($id);
} elseif ($type === "attendance") {
    $id = $_GET['attendance_id'] ?? null;
    $singleRecord = $attendanceManager->getAttendanceById($id);
} else {
    die("Invalid record type!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Record</title>
  <style>
    body {
        font-family: "Arial", sans-serif;
        background-color: #fff1f2;
        color: #333;
        margin: 0;
        padding: 20px;
    }

    h1 {
        color: dimgray;
        font-weight: bold;
    }

    a {
        display: inline-block;
        margin-bottom: 20px;
        color: #896A67;
        text-decoration: none;
        font-weight: bold;
        border: 1px solid #896A67;
        padding: 6px 12px;
        border-radius: 5px;
    }

    a:hover {
        background: #896A67;
        color: white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 12px;
        text-align: left;
    }

    th {
        background: #c8aeb0;
        color: white;
    }

    input[type="text"], 
    input[type="email"], 
    input[type="number"], 
    input[type="date"] {
        width: 90%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    input[type="submit"] {
        background: #896A67;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }

    input[type="submit"]:hover {
        background: #c8aeb0;
    }
  </style>
</head>
<body>
  <h1>Edit <?php echo ucfirst($type); ?> Record</h1>
  <a href="index.php">Return to Home</a>

  <table>
    <tr>
      <?php if ($type === "student") { ?>
        <th>ID</th><th>Full Name</th><th>Email</th><th>Course</th><th>Action</th>
        <tr>
          <td><?php echo $singleRecord['id']; ?></td>
          <form action="handleforms.php" method="POST">
            <td><input type="text" name="full_name" value="<?php echo $singleRecord['full_name']; ?>"></td>
            <td><input type="email" name="email" value="<?php echo $singleRecord['email']; ?>"></td>
            <td><input type="text" name="course" value="<?php echo $singleRecord['course']; ?>"></td>
            <td>
              <input type="hidden" name="student_id" value="<?php echo $singleRecord['id']; ?>">
              <input type="submit" name="updateStudentBtn" value="Save">
            </td>
          </form>
        </tr>
      <?php } elseif ($type === "attendance") { ?>
        <th>ID</th><th>Student ID</th><th>Status</th><th>Date</th><th>Remarks</th><th>Action</th>
        <tr>
          <td><?php echo $singleRecord['id']; ?></td>
          <form action="handleforms.php" method="POST">
            <td><input type="number" name="student_id" value="<?php echo $singleRecord['student_id']; ?>"></td>
            <td><input type="text" name="status" value="<?php echo $singleRecord['status']; ?>"></td>
            <td><input type="date" name="attendance_date" value="<?php echo $singleRecord['attendance_date']; ?>"></td>
            <td><input type="text" name="remarks" value="<?php echo $singleRecord['remarks']; ?>"></td>
            <td>
              <input type="hidden" name="attendance_id" value="<?php echo $singleRecord['id']; ?>">
              <input type="submit" name="updateAttendanceBtn" value="Save">
            </td>
          </form>
        </tr>
      <?php } ?>
    </tr>
  </table>
</body>
</html>