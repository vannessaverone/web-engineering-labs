<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <img src="img/logo.png" width="100" length="100" >
                <div class="title-section">
                    <h1>Student Registration System</h1>
                    <p>Faculty of Computing and Informatics - Universiti Malaysia Sabah</p>
                </div>
            </div>
        </div>
    </header>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand"></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <section class="registration-form">
            <h2>Student Registration Form</h2>
            
            <?php
            if (isset($_GET['error'])) {
                $error = $_GET['error'];
                echo "<div class='error-message'>$error</div>";
            }
            
            if (isset($_GET['success'])) {
                $success = $_GET['success'];
                echo "<div class='success-message'>$success</div>";
            }
            ?>
            
            <form action="process.php" method="POST">
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="matric">Matric Number:</label>
                    <input type="text" id="matric" name="matric" required 
                           pattern="[A-Z]{2}\d{8}" title="Format: AB12345678"
                           value="<?php echo isset($_GET['matric']) ? htmlspecialchars($_GET['matric']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" 
                           pattern="[0-9]{10,11}" title="10-11 digit phone number"
                           value="<?php echo isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" min="17" max="30" required 
                           value="<?php echo isset($_GET['age']) ? htmlspecialchars($_GET['age']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Gender:</label>
                    <div class="radio-group">
                        <input type="radio" id="male" name="gender" value="male" 
                               <?php echo (isset($_GET['gender']) && $_GET['gender'] == 'male') ? 'checked' : ''; ?> required>
                        <label for="male">Male</label>
                        
                        <input type="radio" id="female" name="gender" value="female"
                               <?php echo (isset($_GET['gender']) && $_GET['gender'] == 'female') ? 'checked' : ''; ?>>
                        <label for="female">Female</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="course">Course:</label>
                    <select id="course" name="course" required>
                        <option value="">- Please Select -</option>
                        <option value="cs" <?php echo (isset($_GET['course']) && $_GET['course'] == 'cs') ? 'selected' : ''; ?>>Software Engineering</option>
                        <option value="it" <?php echo (isset($_GET['course']) && $_GET['course'] == 'it') ? 'selected' : ''; ?>>Data Science</option>
                        <option value="se" <?php echo (isset($_GET['course']) && $_GET['course'] == 'se') ? 'selected' : ''; ?>>Network Engineering</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Interests:</label>
                    <div class="checkbox-group">
                        <input type="checkbox" id="programming" name="interests[]" value="programming"
                               <?php echo (isset($_GET['interests']) && in_array('programming', $_GET['interests'])) ? 'checked' : ''; ?>>
                        <label for="programming">Programming</label>
                        
                        <input type="checkbox" id="data" name="interests[]" value="data"
                               <?php echo (isset($_GET['interests']) && in_array('data', $_GET['interests'])) ? 'checked' : ''; ?>>
                        <label for="data">Data</label>
                        
                        <input type="checkbox" id="networking" name="interests[]" value="networking"
                               <?php echo (isset($_GET['interests']) && in_array('networking', $_GET['interests'])) ? 'checked' : ''; ?>>
                        <label for="networking">Networking</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="remarks">Remarks:</label>
                    <textarea id="remarks" name="remarks" rows="3"><?php echo isset($_GET['remarks']) ? htmlspecialchars($_GET['remarks']) : ''; ?></textarea>
                </div>
                
                <div class="form-buttons">
                    <button type="submit">Register</button>
                    <button type="reset">Reset</button>
                </div>
            </form>
        </section>
        
        <section id="about" class="about-section">
            <h2>About This System</h2>
            <p>This student registration system demonstrates the use of:</p>
            <ul>
                <li>HTML5 form elements and validation</li>
                <li>CSS styling and responsive design</li>
                <li>PHP form processing and validation</li>
                <li>Basic PHP decision making and loops</li>
            </ul>
            
            <?php
            define("UNIVERSITY", "Universiti Malaysia Sabah");
            $current_year = 2025;
            $semester = "Semester 1";
            
            echo "<p><strong>Institution:</strong> " . UNIVERSITY . "</p>";
            echo "<p><strong>Academic Session:</strong> $semester $current_year</p>";
            
            $min_age = 17;
            $max_age = 30;
            $age_range = $max_age - $min_age;
            echo "<p><strong>Age Range:</strong> $min_age - $max_age (Range: $age_range years)</p>";
            ?>
        </section>
    </main>

    <footer>
        <p>Copyright © 2025 Faculty of Computing and Informatics</p>
        <p>Matric Number: <?php echo isset($_GET['matric']) ? htmlspecialchars($_GET['matric']) : 'BI23110283'; ?></p>
    </footer>
</body>
</html>