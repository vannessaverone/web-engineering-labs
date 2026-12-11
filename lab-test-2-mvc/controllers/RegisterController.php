<?php
// Use __DIR__ to ensure correct file paths
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/User.php';

class RegisterController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    // Default Page: Show the Registration Form
    public function index() {
        // Load the register view
        include __DIR__ . '/../views/register.php';
    }

    // Action: Handle Form Submission
    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $errors = [];
            
            // Validation
            if (empty($_POST['name'])) $errors[] = "Name is required";
            if (empty($_POST['matric'])) $errors[] = "Matric number is required";
            if (empty($_POST['email'])) $errors[] = "Email is required";
            if (empty($_POST['age']) || $_POST['age'] < 17 || $_POST['age'] > 30) $errors[] = "Age must be between 17-30";
            
            // Handle Interests (Array to String)
            $interests = isset($_POST['interests']) ? implode(", ", $_POST['interests']) : "";

            // If there are errors, redirect back
            if (!empty($errors)) {
                $errorMessage = implode(", ", $errors);
                header("Location: index.php?error=" . urlencode($errorMessage));
                exit();
            }

            // Prepare Data Array
            $data = [
                'name' => $_POST['name'],
                'matric' => $_POST['matric'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'age' => $_POST['age'],
                'gender' => $_POST['gender'],
                'course' => $_POST['course'],
                'interests' => $interests,
                'remarks' => $_POST['remarks'],
                'password' => $_POST['password']
            ];

            // Call Model to Save Data
            if ($this->user->register($data)) {
                header("Location: index.php?action=list&success=Registration Successful");
            } else {
                header("Location: index.php?error=Database Error (Matric might already exist)");
            }
        }
    }

    // Action: Show the List of Students
    public function list() {
        // Fetch data from Model
        $stmt = $this->user->getAll();
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Load the list view
        include __DIR__ . '/../views/list.php';
    }
}
?>