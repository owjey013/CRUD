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
  <title>Delete Record</title>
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

    h3 {
        color: darkred;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: #fff;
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

    input[type="submit"] {
        background: #896A67;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: #c8aeb0;
    }
  </style>
</head>
<body>
  <h1>Delete <?php echo ucfirst($type); ?> Record</h1>
  <h3>Are you sure you want to delete this record?</h3>
  <a href="index.php">Return to home</a>

  <table>
    <?php if ($type === "student") { ?>
      <tr>
        <th>ID</th><th>Full Name</th><th>Email</th><th>Course</th><th>Action</th>
      </tr>
      <tr>
        <td><?php echo $singleRecord['id']; ?></td>
        <form action="handleforms.php" method="POST">
          <td><?php echo $singleRecord['full_name']; ?></td>
          <td><?php echo $singleRecord['email']; ?></td>
          <td><?php echo $singleRecord['course']; ?></td>
          <td>
            <input type="hidden" name="student_id" value="<?php echo $singleRecord['id']; ?>">
            <input type="submit" name="deleteStudentBtn" value="Delete">
          </td>
        </form>
      </tr>
    <?php } elseif ($type === "attendance") { ?>
      <tr>
        <th>ID</th><th>Student ID</th><th>Status</th><th>Date</th><th>Remarks</th><th>Action</th>
      </tr>
      <tr>
        <td><?php echo $singleRecord['id']; ?></td>
        <form action="handleforms.php" method="POST">
          <td><?php echo $singleRecord['student_id']; ?></td>
          <td><?php echo $singleRecord['status']; ?></td>
          <td><?php echo $singleRecord['attendance_date']; ?></td>
          <td><?php echo $singleRecord['remarks']; ?></td>
          <td>
            <input type="hidden" name="attendance_id" value="<?php echo $singleRecord['id']; ?>">
            <input type="submit" name="deleteAttendanceBtn" value="Delete">
          </td>
        </form>
      </tr>
    <?php } ?>
  </table>
</body>
</html>