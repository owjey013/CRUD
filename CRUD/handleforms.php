<?php
require_once 'classes/student.php';
require_once 'classes/attendance.php';

$studentManager = new Student();
$attendanceManager = new Attendance();

if (isset($_POST['insertStudentBtn'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $studentManager->createStudent($full_name, $email, $course);

    header("Location: index.php");
    exit;
}

if (isset($_POST['updateStudentBtn'])) {
    $id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $studentManager->updateStudent($id, $full_name, $email, $course);

    header("Location: index.php");
    exit;
}

if (isset($_POST['deleteStudentBtn'])) {
    $id = $_POST['student_id'];
    $studentManager->deleteStudent($id);

    header("Location: index.php");
    exit;
}

if (isset($_POST['insertAttendanceBtn'])) {
    $student_id = $_POST['student_id'];
    $status = $_POST['status'];
    $attendance_date = $_POST['attendance_date'];
    $remarks = $_POST['remarks'];

    $attendanceManager->createAttendance($student_id, $status, $attendance_date, $remarks);

    header("Location: index.php");
    exit;
}

if (isset($_POST['updateAttendanceBtn'])) {
    $id = $_POST['attendance_id'];
    $student_id = $_POST['student_id'];
    $status = $_POST['status'];
    $attendance_date = $_POST['attendance_date'];
    $remarks = $_POST['remarks'];

    $attendanceManager->updateAttendance($id, $student_id, $status, $attendance_date, $remarks);

    header("Location: index.php");
    exit;
}

if (isset($_POST['deleteAttendanceBtn'])) {
    $id = $_POST['attendance_id'];
    $attendanceManager->deleteAttendance($id);

    header("Location: index.php");
    exit;
}

?>