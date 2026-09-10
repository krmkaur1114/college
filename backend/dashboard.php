<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: ../home.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Kamla Nehru College for Women</title>
    <link rel="stylesheet" type="text/css" href="../static/css/style.css">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>

<body>

    <div class="top-bar">
        <img src="../static/image/logo.jpg" alt="College Logo" class="logo">
        <h1 class="college-name">Kamla Nehru College for Women, Phagwara</h1>
        <div class="phone-number"><i class="fa-solid fa-phone"></i> Phone: +91-7814533315</div>
    </div>

    <nav class="nav-links-container">
        <a href="../home.html" class="nav-link">Home</a>
        <a href="#" class="nav-link">About</a>
        <a href="#" class="nav-link">Academics</a>
        <a href="#" class="nav-link">Infrastructure</a>
        <a href="register.php" class="nav-link">Register</a>
    </nav>

    <div class="dashboard">
        <div class="menu">
            <div class="menu-box">
                <h2>Faculty</h2>
                <a href="faculty/add.php">Add Faculty</a>
                <a href="faculty/manage.php">Manage Faculty</a>
            </div>
            <div class="menu-box">
                <h2>Course</h2>
                <a href="course/add.php">Add Course</a>
                <a href="course/manage.php">Manage Course</a>
            </div>
            <div class="menu-box">
                <h2>Activity</h2>
                <a href="activity/add.php">Add Activity</a>
                <a href="activity/manage.php">Manage Activity</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Kamla Nehru College for Women. All Rights Reserved. </p>
    </footer>

</body>
</html>
