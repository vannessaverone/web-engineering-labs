<?php ob_start(); ?>

<section class="registration-form">
    <h2>Student Registration Form</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="error-message" style="background-color: #ffdddd; color: red; padding: 10px; margin-bottom: 10px; border: 1px solid red;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <form action="index.php?action=register" method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="matric">Matric Number:</label>
            <input type="text" name="matric" pattern="[A-Z]{2}\d{8}" title="Format: AB12345678" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number:</label>
            <input type="tel" name="phone" pattern="[0-9]{10,11}">
        </div>

        <div class="form-group">
            <label for="age">Age:</label>
            <input type="number" name="age" min="17" max="30" required>
        </div>

        <div class="form-group">
            <label>Gender:</label>
            <div class="radio-group">
                <input type="radio" id="male" name="gender" value="male" required> <label for="male">Male</label>
                <input type="radio" id="female" name="gender" value="female"> <label for="female">Female</label>
            </div>
        </div>

        <div class="form-group">
            <label for="course">Course:</label>
            <select name="course" required>
                <option value="">- Please Select -</option>
                <option value="Software Engineering">Software Engineering</option>
                <option value="Data Science">Data Science</option>
                <option value="Network Engineering">Network Engineering</option>
            </select>
        </div>

        <div class="form-group">
            <label>Interests:</label>
            <div class="checkbox-group">
                <input type="checkbox" name="interests[]" value="Programming"> <label>Programming</label>
                <input type="checkbox" name="interests[]" value="Data"> <label>Data</label>
                <input type="checkbox" name="interests[]" value="Networking"> <label>Networking</label>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" required minlength="6">
        </div>

        <div class="form-group">
            <label for="remarks">Remarks:</label>
            <textarea name="remarks" rows="3"></textarea>
        </div>

        <div class="form-buttons">
            <button type="submit">Register</button>
            <button type="reset">Reset</button>
        </div>
    </form>
</section>

<?php 
$content = ob_get_clean(); 
include __DIR__ . '/layout.php'; 
?>