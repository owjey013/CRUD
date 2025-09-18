<?php
require_once 'database.php';

class Attendance extends Database {
    protected $table = "attendance";

    public function createAttendance($student_id, $status, $attendance_date, $remarks) {
        $data = [
            "student_id" => $student_id,
            "status" => $status,
            "attendance_date" => $attendance_date,
            "remarks" => $remarks
        ];
        return $this->insert($this->table, $data);
    }

    public function getAttendance() {
        return $this->selectAll($this->table);
    }

    public function getAttendanceById($id) {
        return $this->selectOne($this->table, "id = :id", ["id" => $id]);
    }

    public function updateAttendance($id, $student_id, $status, $attendance_date, $remarks) {
        $data = [
            "student_id" => $student_id,
            "status" => $status,
            "attendance_date" => $attendance_date,
            "remarks" => $remarks
        ];
        return $this->update($this->table, $data, "id = :id", ["id" => $id]);
    }

    public function deleteAttendance($id) {
        return $this->delete($this->table, "id = :id", ["id" => $id]);
    }
}