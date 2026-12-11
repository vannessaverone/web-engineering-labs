<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $name = $_POST['name'];
    $matric = $_POST['matric'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $password = $_POST['password'];
    
    
    $errors = "";
    
    if (empty($name)) {
        $errors = "Name is required";
    }
    
    if (empty($matric)) {
        $errors = $errors . ", Matric number is required";
    }
    
    if (empty($email)) {
        $errors = $errors . ", Email is required";
    }
    
    if (empty($age)) {
        $errors = $errors . ", Age is required";
    } elseif ($age < 17 || $age > 30) {
        $errors = $errors . ", Age must be between 17 and 30";
    }
    
    if (empty($gender)) {
        $errors = $errors . ", Gender is required";
    }
    
    if (empty($course)) {
        $errors = $errors . ", Course is required";
    }
    
    if (empty($password)) {
        $errors = $errors . ", Password is required";
    } elseif (strlen($password) < 6) {
        $errors = $errors . ", Password must be at least 6 characters";
    }
    
    
    if (substr($errors, 0, 2) == ", ") {
        $errors = substr($errors, 2);
    }
    
   
    if (!empty($errors)) {
        echo "<script>alert('$errors'); window.history.back();</script>";
        exit();
    }
    
   
    $course_name = "";
    if ($course == "cs") {
        $course_name = "Computer Science";
    } elseif ($course == "it") {
        $course_name = "Information Technology";
    } elseif ($course == "se") {
        $course_name = "Software Engineering";
    }
    
    
    echo "<h2>Registration Successful!</h2>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Matric:</strong> $matric</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Age:</strong> $age</p>";
    echo "<p><strong>Gender:</strong> $gender</p>";
    echo "<p><strong>Course:</strong> $course_name</p>";
    echo "<p><strong>Registration Date:</strong> " . date("Y-m-d") . "</p>";
    
    echo "<br><a href='index.php'>Back to Form</a>";
    
} else {
 
    header("Location: index.php");
    exit();
}
?>