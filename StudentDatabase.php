<?php
class StudentDatabase {
    private $conn;
    private $message = 'How are you';

    public function __construct($servername, $username, $password, $dbname) {
        $this->message = 'Good Morning';
        $this->conn = new mysqli($servername, $username, $password, $dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    // public function sayHello() {
    //     echo 'Hi! ' . $this->message;
    // }

    // ✅ Add a new student
    public function addStudent($image, $name, $email, $phone, $dob) {
        $stmt = $this->conn->prepare("INSERT INTO students (image, name, email, phone, dob) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $image, $name, $email, $phone, $dob);
        return $stmt->execute();
    }

    // ✅ Update existing student
    public function updateStudent($id, $image, $name, $email, $phone, $dob) {
        if ($image) {
            $stmt = $this->conn->prepare("UPDATE students SET image=?, name=?, email=?, phone=?, dob=? WHERE id=?");
            $stmt->bind_param("sssssi", $image, $name, $email, $phone, $dob, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE students SET name=?, email=?, phone=?, dob=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $email, $phone, $dob, $id);
        }
        return $stmt->execute();
    }

    // ✅ Delete student by ID
    public function deleteStudent($id) {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ✅ Get one student
    public function getStudentById($id) {
        $result = $this->conn->query("SELECT * FROM students WHERE id = $id");
        return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : [];
    }

    // ✅ Count total students
    public function getTotalRecords($where = "") {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM students $where");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    // ✅ Fetch students list
    public function getStudents($where = "", $orderBy = "ORDER BY id DESC", $limitQuery = "") {
        $students = [];
        $sql = "SELECT * FROM students $where $orderBy $limitQuery";
        $result = $this->conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $students = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $students;
    }

    // ✅ Close connection
    public function close() {
        $this->conn->close();
    }
}
?>
