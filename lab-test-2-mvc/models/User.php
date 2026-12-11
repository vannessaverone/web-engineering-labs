<?php
class User {
    private $conn;
    private $table_name = "students";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Save user to database
    public function register($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                 (name, matric, email, phone, age, gender, course, interests, remarks, password) 
                 VALUES (:name, :matric, :email, :phone, :age, :gender, :course, :interests, :remarks, :password)";

        $stmt = $this->conn->prepare($query);

        // Bind parameters (Secure against SQL Injection)
        $stmt->bindParam(":name", htmlspecialchars(strip_tags($data['name'])));
        $stmt->bindParam(":matric", htmlspecialchars(strip_tags($data['matric'])));
        $stmt->bindParam(":email", htmlspecialchars(strip_tags($data['email'])));
        $stmt->bindParam(":phone", htmlspecialchars(strip_tags($data['phone'])));
        $stmt->bindParam(":age", htmlspecialchars(strip_tags($data['age'])));
        $stmt->bindParam(":gender", htmlspecialchars(strip_tags($data['gender'])));
        $stmt->bindParam(":course", htmlspecialchars(strip_tags($data['course'])));
        $stmt->bindParam(":interests", $data['interests']);
        $stmt->bindParam(":remarks", htmlspecialchars(strip_tags($data['remarks'])));
        // Hash password
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bindParam(":password", $hashed_password);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Fetch all users
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>