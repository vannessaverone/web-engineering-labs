<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <img src="assets/img/logo.jpg" width="100" alt="UMS Logo">
                <div class="title-section">
                    <h1>Student Registration System</h1>
                    <p>Faculty of Computing and Informatics - Universiti Malaysia Sabah</p>
                </div>
            </div>
        </div>
    </header>

    <nav class="navbar">
        <div class="nav-container">
            <ul class="nav-links">
                <li><a href="index.php">Register</a></li>
                <li><a href="index.php?action=list">View List</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <?php echo $content; ?>
    </main>

    <footer>
        <p>Copyright © 2026 Faculty of Computing and Informatics</p>
        <p>Matric Number: BI23110283</p>
    </footer>
</body>
</html>