<?php ob_start(); ?>

<section class="registration-form">
    <h2>Registered Students List</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="success-message" style="background-color: #ddffdd; color: green; padding: 10px; margin-bottom: 10px; border: 1px solid green;">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #379de1; color: white;">
                <th>Matric</th>
                <th>Name</th>
                <th>Course</th>
                <th>Gender</th>
                <th>Interests</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach ($students as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['matric']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['course']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['interests']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">No students registered yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        <a href="index.php"><button>Register New Student</button></a>
    </div>
</section>

<?php 
$content = ob_get_clean(); 
include __DIR__ . '/layout.php'; 
?>