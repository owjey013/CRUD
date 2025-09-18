<?php
require_once 'classes/student.php';
require_once 'classes/attendance.php';

$studentManager = new Student();
$attendanceManager = new Attendance();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student & Attendance Management</title>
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
        margin-right: 15px;
    }

    h2 {
        color: dimgray;
        display: inline-block;
        margin-right: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        background: #fff;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }

    th {
        background: #c8aeb0;
        color: white;
    }

    a {
        color: #896A67;
        text-decoration: none;
        font-weight: bold;
        margin-right: 10px;
    }

    a:hover {
        text-decoration: underline;
    }

    .form-box {
        background: #fff;
        border: 2px solid #896A67;
        border-radius: 8px;
        padding: 20px;
        margin: 20px 0;
        max-width: 500px;
        display: none;
    }

    label {
        display: block;
        margin-bottom: 5px;
        color: #896A67;
    }

    input[type="text"], 
    input[type="email"], 
    input[type="number"], 
    input[type="date"] {
        width: 95%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    input[type="submit"] {
        background: #896A67;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: #c8aeb0;
    }

    .toggle-btn {
        background: #896A67;
        color: #fff;
        border: none;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
    }

    .toggle-btn:hover {
        background: #c8aeb0;
    }
  </style>
</head>

<body>
  <h1>Student & Attendance Management</h1> 
  <h2>List of Students</h2>
  <button class="toggle-btn" onclick="toggleForm('studentForm')">Add Student</button>
  
  <div id="studentForm" class="form-box">
    <form action="handleforms.php" method="POST">
      <label for="full_name">Full Name</label>
      <input type="text" name="full_name" required>
      <label for="email">Email</label>
      <input type="email" name="email" required>
      <label for="course">Course</label>
      <input type="text" name="course" required>
      <input type="submit" name="insertStudentBtn" value="Add Student">
    </form>
  </div>

  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Course</th>
      <th>Action</th>
    </tr>
    <?php $allStudents = $studentManager->getStudents(); ?>
    <?php foreach ($allStudents as $student) { ?>
      <tr>
        <td><?php echo $student['id']; ?></td>
        <td><?php echo $student['full_name']; ?></td>
        <td><?php echo $student['email']; ?></td>
        <td><?php echo $student['course']; ?></td>
        <td>
          <a href="edit.php?type=student&student_id=<?php echo $student['id']; ?>">Edit</a>
          <a href="delete.php?type=student&student_id=<?php echo $student['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <h2>Attendance Records</h2>
  <button class="toggle-btn" onclick="toggleForm('attendanceForm')">Add Attendance</button>
  
  <div id="attendanceForm" class="form-box">
    <form action="handleforms.php" method="POST">
      <label for="student_id">Student ID</label>
      <input type="number" name="student_id" required>
      <label for="status">Status</label>
      <input type="text" name="status" placeholder="Present/Absent/Late" required>
      <label for="attendance_date">Date</label>
      <input type="date" name="attendance_date" required>
      <label for="remarks">Remarks</label>
      <input type="text" name="remarks">
      <input type="submit" name="insertAttendanceBtn" value="Add Attendance">
    </form>
  </div>

  <table>
    <tr>
      <th>ID</th>
      <th>Student ID</th>
      <th>Status</th>
      <th>Date</th>
      <th>Remarks</th>
      <th>Action</th>
    </tr>
    <?php $allAttendance = $attendanceManager->getAttendance(); ?>
    <?php foreach ($allAttendance as $attendance) { ?>
      <tr>
        <td><?php echo $attendance['id']; ?></td>
        <td><?php echo $attendance['student_id']; ?></td>
        <td><?php echo $attendance['status']; ?></td>
        <td><?php echo $attendance['attendance_date']; ?></td>
        <td><?php echo $attendance['remarks']; ?></td>
        <td>
          <a href="edit.php?type=attendance&attendance_id=<?php echo $attendance['id']; ?>">Edit</a>
          <a href="delete.php?type=attendance&attendance_id=<?php echo $attendance['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <script>
    function toggleForm(formId) {
      let form = document.getElementById(formId);
      form.style.display = (form.style.display === "block") ? "none" : "block";
    }
  </script>

</body>
</html>