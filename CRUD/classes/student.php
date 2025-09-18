<?php
require_once 'database.php';

class Student extends Database {
    protected $table = "students";

    public function createStudent($full_name, $email, $course) {
        $data = [
            "full_name" => $full_name,
            "email" => $email,
            "course" => $course,
            "date_added" => date("Y-m-d H:i:s")
        ];
        return $this->insert($this->table, $data);
    }

    public function getStudents() {
        return $this->selectAll($this->table);
    }

    public function getStudentById($id) {
        return $this->selectOne($this->table, "id = :id", ["id" => $id]);
    }

    public function updateStudent($id, $full_name, $email, $course) {
        $data = [
            "full_name" => $full_name,
            "email" => $email,
            "course" => $course
        ];
        return $this->update($this->table, $data, "id = :id", ["id" => $id]);
    }

    public function deleteStudent($id) {
        return $this->delete($this->table, "id = :id", ["id" => $id]);
    }
}